<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Тестовый пользователь',
            'email' => 'test@example.com',
            'password' => Hash::make('test'),
        ]);

        $this->command->info('Тестовые пользователи созданы!');
    }
}