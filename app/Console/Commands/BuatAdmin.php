<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class BuatAdmin extends Command
{
    protected $signature = 'pmb:admin {email} {nama=Administrator} {--role=admin : super-admin|admin|admisi|keuangan|pimpinan} {--password= : kosong = dibuat acak}';

    protected $description = 'Membuat atau mengatur ulang akun staf panel admin PMB';

    public function handle(): int
    {
        $role = $this->option('role');
        if (! in_array($role, User::PERAN_STAF, true)) {
            $this->error('Role harus salah satu dari: ' . implode(', ', User::PERAN_STAF));

            return self::FAILURE;
        }

        $password = $this->option('password') ?: Str::random(12);
        $email    = $this->argument('email');

        $user = User::firstOrNew(['email' => $email]);
        $user->forceFill([
            'username'          => $user->username ?: Str::before($email, '@'),
            'nama_lengkap'      => $this->argument('nama'),
            'no_whatsapp'       => $user->no_whatsapp ?: '-',
            'role'              => $role,
            'password'          => $password,
            'is_verified'       => true,
            'email_verified_at' => now(),
        ])->save();

        $this->info("Akun {$role} siap -> email: {$email} | kata sandi: {$password}");

        return self::SUCCESS;
    }
}
