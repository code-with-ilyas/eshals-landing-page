<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Create or update the super admin account.
     *
     * The email and password come from the .env file
     * (SUPER_ADMIN_EMAIL / SUPER_ADMIN_PASSWORD) so no credential
     * is ever committed to the repository. Running the seeder again
     * updates the same account instead of creating a duplicate.
     */
    public function run(): void
    {
        $name = config('shop.super_admin.name') ?: 'Super Admin';
        $email = config('shop.super_admin.email');
        $password = config('shop.super_admin.password');

        if (! $email || ! $password) {
            $this->command?->warn('Super admin skipped: set SUPER_ADMIN_EMAIL and SUPER_ADMIN_PASSWORD in .env first.');

            return;
        }

        $admin = User::firstOrNew(['email' => $email]);

        $admin->forceFill([
            'name' => $name,
            'password' => Hash::make($password),
            'role' => User::ROLE_SUPER_ADMIN,
            'email_verified_at' => now(),
        ])->save();

        $this->command?->info("Super admin ready: {$email}");
    }
}
