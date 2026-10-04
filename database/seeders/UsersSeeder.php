<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $employer = User::query()->updateOrCreate(['email' => 'admin@hh.kz'], [
            'name' => 'Admin',
            'password' => Hash::make('password'),
            'role' => UserRole::Employer,
            'email_verified_at' => now(),
        ]);

        $employer->company()->updateOrCreate([], [
            'name' => 'JobFinder Team',
            'location' => 'Алматы',
        ]);

        User::query()->updateOrCreate(['email' => 'user@hh.kz'], [
            'name' => 'User',
            'password' => Hash::make('password'),
            'role' => UserRole::Applicant,
            'email_verified_at' => now(),
        ]);
    }
}
