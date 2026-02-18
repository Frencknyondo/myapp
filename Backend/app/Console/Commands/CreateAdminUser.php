<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-admin-user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an admin user for UniMarket';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@unimarket.com'],
            [
                'name' => 'UniMarket Admin',
                'password' => Hash::make('admin123456'),
                'role' => 'admin',
            ]
        );

        $this->info("✓ Admin user created/updated:");
        $this->line("  Email: {$admin->email}");
        $this->line("  Name: {$admin->name}");
        $this->line("  Role: {$admin->role}");
        $this->line("  Password: admin123456");

        $this->line("\n📊 All users in database:");
        User::all()->each(function ($user) {
            $this->line("  - {$user->name} ({$user->email}) - Role: {$user->role}");
        });
    }
}
