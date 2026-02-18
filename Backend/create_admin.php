<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Artisan script to create admin user
$this->info('Creating admin user...');

// Get or create admin user
$admin = User::updateOrCreate(
    ['email' => 'admin@unimarket.com'],
    [
        'name' => 'UniMarket Admin',
        'password' => Hash::make('admin123456'),
        'role' => 'admin',
    ]
);

$this->info("✓ Admin user - {$admin->email} (Role: {$admin->role})");

// Display all users
$this->info("\nAll users in database:");
User::all()->each(function ($user) {
    $this->line("- {$user->name} ({$user->email}) - Role: {$user->role}");
});
