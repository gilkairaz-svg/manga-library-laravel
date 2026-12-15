<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

/**
 * Padanan setup_admin.php. Dijalankan lewat terminal (bukan URL publik) agar tidak
 * bisa diakses dari browser: php artisan admin:setup
 */
class SetupAdmin extends Command
{
    protected $signature = 'admin:setup';

    protected $description = 'Membuat akun admin awal (admin / admin123) jika belum ada';

    public function handle(): int
    {
        if (Admin::where('username', 'admin')->exists()) {
            $this->line('Akun admin sudah tersedia. Username: admin');

            return self::SUCCESS;
        }

        Admin::create(['username' => 'admin', 'password' => Hash::make('admin123')]);
        $this->info('Akun awal berhasil dibuat. Username: admin | Password: admin123');

        return self::SUCCESS;
    }
}
