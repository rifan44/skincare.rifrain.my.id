<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ResetAdminPassword extends Command
{
    protected $signature = 'pos:admin:reset-password';

    protected $description = 'Atur ulang password admin melalui prompt terminal yang aman';

    public function handle(): int
    {
        $admins = User::query()->where('role', 'admin')->orderBy('email')->get(['id', 'email']);

        if ($admins->isEmpty()) {
            $this->components->error('Belum ada akun admin. Gunakan php artisan pos:admin:create untuk membuat admin pertama.');

            return self::FAILURE;
        }

        $this->table(['Email admin'], $admins->map(fn (User $admin) => [$admin->email])->all());
        $email = mb_strtolower(trim((string) $this->ask('Email admin yang password-nya akan diatur ulang')));
        $admin = $admins->first(fn (User $candidate) => mb_strtolower($candidate->email) === $email);

        if (! $admin) {
            $this->components->error('Email tersebut tidak cocok dengan akun admin yang tersedia.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password baru (minimal 12 karakter)');
        $confirmation = (string) $this->secret('Konfirmasi password baru');

        if (mb_strlen($password) < 12 || ! hash_equals($password, $confirmation)) {
            $this->components->error('Password harus minimal 12 karakter dan konfirmasinya harus sama.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($admin, $password): void {
            $lockedAdmin = User::query()->whereKey($admin->id)->where('role', 'admin')->lockForUpdate()->firstOrFail();
            $lockedAdmin->password = Hash::make($password);
            $lockedAdmin->save();
        });

        $this->components->info('Password admin berhasil diatur ulang. Password tidak ditampilkan di terminal.');

        return self::SUCCESS;
    }
}
