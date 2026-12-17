<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';
    protected $description = 'Buat akun administrator website kampus secara interaktif';

    public function handle(): int
    {
        $data = [
            'name' => $this->ask('Nama admin'),
            'email' => Str::lower($this->ask('Email admin') ?? ''),
            'password' => $this->secret('Kata sandi (minimal 12 karakter, huruf dan angka)'),
            'password_confirmation' => $this->secret('Ulangi kata sandi'),
        ];
        $validator = Validator::make($data, [
            'name' => 'required|string|max:255', 'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()],
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) $this->error($error);
            return self::FAILURE;
        }
        User::create(collect($data)->except('password_confirmation')->all());
        $this->info('Akun admin berhasil dibuat. Silakan masuk di /admin.');
        return self::SUCCESS;
    }
}
