<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Membuat/memastikan akun admin awal dari variabel lingkungan.
     */
    public function run(): void
    {
        $email = trim((string) env('ADMIN_INITIAL_EMAIL', ''));
        $password = (string) env('ADMIN_INITIAL_PASSWORD', '');

        if ($email === '' || $password === '') {
            $this->command?->warn('AdminUserSeeder dilewati: ADMIN_INITIAL_EMAIL atau ADMIN_INITIAL_PASSWORD belum diisi di .env.');

            return;
        }

        if (mb_strlen($password) < 12) {
            $this->command?->warn('AdminUserSeeder dilewati: ADMIN_INITIAL_PASSWORD harus minimal 12 karakter.');

            return;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = $user->exists ? $user->name : 'Administrator ABDUL JAYA';
        $user->password = Hash::make($password);
        $user->email_verified_at ??= now();
        $user->is_admin = true;
        $user->save();
    }
}
