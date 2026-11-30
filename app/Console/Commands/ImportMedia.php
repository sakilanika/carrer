<?php

namespace App\Console\Commands;

use App\Models\Media;
use App\Models\Section;
use App\Support\SiteContent;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

#[Signature('media:import')]
#[Description('Move images referenced as /storage/... in site content into the database (media table)')]
class ImportMedia extends Command
{
    public function handle(): int
    {
        $imported = 0;
        $missing = [];

        foreach (Section::all() as $section) {
            $json = json_encode($section->data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

            $updated = preg_replace_callback('#/storage/([A-Za-z0-9._/-]+\.(?:png|jpe?g|webp|gif))#i', function ($m) use (&$imported, &$missing) {
                $disk = Storage::disk('public');

                if (! $disk->exists($m[1])) {
                    $missing[] = $m[0];

                    return $m[0];
                }

                $imported++;

                return Media::fromBytes($disk->get($m[1]), $disk->mimeType($m[1]), basename($m[1]))->url();
            }, $json);

            if ($updated !== $json) {
                $section->update(['data' => json_decode($updated, true)]);
            }
        }

        SiteContent::flush();

        $this->info("Imported {$imported} image reference(s) into the database.");
        foreach (array_unique($missing) as $path) {
            $this->warn("File not found, left unchanged: {$path}");
        }

        return self::SUCCESS;
    }
}
