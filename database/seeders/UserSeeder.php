<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Тестовые пользователи для `php artisan migrate:fresh --seed`.
 * Пароль у всех: password. Администратора назначают через tinker.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Арина', 'username' => 'arina', 'email' => 'arina@example.com'],
            ['name' => 'Магнус', 'username' => 'magnus', 'email' => 'magnus@example.com'],
            ['name' => 'Юдит', 'username' => 'judit', 'email' => 'judit@example.com'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['username' => $user['username']],
                $user + ['password' => 'password']
            );
        }
    }
}
