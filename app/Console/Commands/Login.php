<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class Login extends Command
{
    protected $signature = 'app:login {--email=} {--password=}';

    protected $description = 'Authenticate a user and return a Sanctum API token';

    public function handle(): int
    {
        $email = $this->option('email') ?? $this->ask('Email');
        $password = $this->option('password') ?? $this->secret('Password');

        $user = User::whereEmail($email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            $this->error('Invalid credentials.');

            return Command::FAILURE;
        }

        $token = $user->createToken('cli-login')->plainTextToken;

        $this->info('Token: '.$token);

        return Command::SUCCESS;
    }
}
