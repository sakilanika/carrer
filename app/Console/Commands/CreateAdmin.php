<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('admin:create {email?} {--name=Admin}')]
#[Description('Create an admin user, or reset the password of an existing one')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $email = $this->argument('email') ?? $this->ask('Admin email');
        $password = $this->secret('Password (min 8 characters)');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $password) < 8) {
            $this->error('A valid email and a password of at least 8 characters are required.');

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            ['name' => $this->option('name'), 'password' => $password],
        );

        $this->info(($user->wasRecentlyCreated ? 'Created' : 'Updated')." admin: {$user->email}");

        return self::SUCCESS;
    }
}
