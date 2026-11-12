<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's users.
     */
    public function run(): void
    {
        $roles = collect(['admin', 'teacher', 'parent'])
            ->mapWithKeys(fn (string $name): array => [
                $name => Role::firstOrCreate(['name' => $name]),
            ]);

        $users = [
            [
                'role' => 'admin',
                'name' => 'Анна',
                'surname' => 'Иванова',
                'patronymic' => 'Сергеевна',
                'login' => 'admin',
                'email' => 'admin@example.com',
            ],
            [
                'role' => 'teacher',
                'name' => 'Мария',
                'surname' => 'Петрова',
                'patronymic' => 'Александровна',
                'login' => 'teacher',
                'email' => 'teacher@example.com',
            ],
            [
                'role' => 'parent',
                'name' => 'Ольга',
                'surname' => 'Смирнова',
                'patronymic' => 'Дмитриевна',
                'login' => 'parent',
                'email' => 'parent@example.com',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['login' => $data['login']],
                [
                    'role_id' => $roles[$data['role']]->id,
                    'name' => $data['name'],
                    'surname' => $data['surname'],
                    'patronymic' => $data['patronymic'],
                    'email' => $data['email'],
                    'email_verified_at' => now(),
                    'password' => 'password',
                ],
            );
        }
    }
}
