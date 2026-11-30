<?php

namespace App\Console\Commands;

use App\Support\SiteContent;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

#[Signature('portfolio:push {url : Target database URL, e.g. postgres://user:pass@host/db?sslmode=require} {--force : Skip the confirmation}')]
#[Description('Copy this site\'s content, admin users, inquiries and images into another (e.g. production) database')]
class PushToDatabase extends Command
{
    private const TABLES = ['users', 'sections', 'media', 'inquiries'];

    public function handle(): int
    {
        $url = $this->argument('url');
        $driver = match (true) {
            str_starts_with($url, 'postgres') => 'pgsql',
            str_starts_with($url, 'mysql') => 'mysql',
            str_starts_with($url, 'sqlite') => 'sqlite',
            default => null,
        };

        if (! $driver) {
            $this->error('Use a postgres://…, mysql://… or sqlite:… database URL.');

            return self::FAILURE;
        }

        $connection = $driver === 'sqlite'
            ? ['database' => preg_replace('#^sqlite:(//)?#', '', $url), 'url' => null]
            : ['url' => $url];
        config(['database.connections.target' => array_merge(config("database.connections.{$driver}"), $connection)]);

        if (! $this->option('force') && ! $this->confirm('This replaces users, content, images and inquiries in the target database. Continue?')) {
            return self::FAILURE;
        }

        $this->info('Running migrations on the target database…');
        Artisan::call('migrate', ['--database' => 'target', '--force' => true], $this->output);

        $target = DB::connection('target');
        $target->transaction(function () use ($target) {
            foreach (array_reverse(self::TABLES) as $table) {
                $target->table($table)->delete();
            }

            foreach (self::TABLES as $table) {
                $count = 0;
                DB::table($table)->orderBy('id')->chunk(50, function ($rows) use ($target, $table, &$count) {
                    $target->table($table)->insert($rows->map(fn ($row) => (array) $row)->all());
                    $count += $rows->count();
                });
                $this->line("  {$table}: {$count} row(s)");
            }
        });

        // Keep auto-increment counters in sync after inserting explicit ids (Postgres).
        if ($driver === 'pgsql') {
            foreach (self::TABLES as $table) {
                $target->statement("SELECT setval(pg_get_serial_sequence('{$table}', 'id'), COALESCE((SELECT MAX(id) FROM {$table}), 1), (SELECT COUNT(*) > 0 FROM {$table}))");
            }
        }

        $target->table('cache')->delete();
        SiteContent::flush();

        $this->info('Done. Your production site now has the same content as this one.');

        return self::SUCCESS;
    }
}
