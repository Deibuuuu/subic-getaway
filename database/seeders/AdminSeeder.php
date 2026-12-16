<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@subicgetaway.test';

        if (User::where('email', $email)->exists()) {
            $this->command->info('Admin account already exists.');

            return;
        }


        $password = $this->command->secret(
            'Choose an admin password of at least 12 characters'
        );

        if (! is_string($password) || strlen($password) < 12) {
            throw new RuntimeException(
                'Password must contain at least 12 characters.'
            );
        }

        User::create([
            'name' => 'Subic Getaway Admin',
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        $this->command->info("Account created: {$email}");
    }
}