<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Create the admin account from the ADMIN_ values in .env.
     *
     * Running it again updates the same account, which is also
     * the way to change the admin password.
     */
    public function run(): void
    {
        $email = Str::lower((string) config('admin.email'));
        $password = (string) config('admin.password');

        if ($email === '' || $password === '') {
            $this->command?->warn('No admin created: set ADMIN_EMAIL and ADMIN_PASSWORD in .env first.');

            return;
        }

        $admin = User::firstOrNew(['email' => $email]);
        $admin->name = config('admin.name');
        $admin->password = $password;
        $admin->role = UserRole::Admin;
        $admin->save();
    }
}
