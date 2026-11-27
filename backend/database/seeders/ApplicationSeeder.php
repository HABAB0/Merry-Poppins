<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\ApplicationStatus;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    /**
     * Seed the application's applications.
     */
    public function run(): void
    {
        $statuses = collect(['new', 'processing', 'done'])
            ->mapWithKeys(fn (string $name): array => [
                $name => ApplicationStatus::firstOrCreate(['name' => $name]),
            ]);

        $applications = [
            [
                'name' => 'Екатерина Иванова',
                'phone' => '+7 (912) 345-67-89',
                'comment' => 'Хотим прийти на экскурсию в субботу',
                'status' => 'new',
                'days_ago' => 1,
            ],
            [
                'name' => 'Сергей Морозов',
                'phone' => '+7 (903) 111-22-33',
                'comment' => 'Интересует группа с логопедом',
                'status' => 'processing',
                'days_ago' => 2,
            ],
            [
                'name' => 'Ольга Кузнецова',
                'phone' => '+7 (926) 777-88-99',
                'comment' => 'Расскажите, пожалуйста, о питании',
                'status' => 'done',
                'days_ago' => 3,
            ],
            [
                'name' => 'Алексей Фёдоров',
                'phone' => '+7 (915) 222-33-44',
                'comment' => 'Нужна подготовка к школе',
                'status' => 'new',
                'days_ago' => 4,
            ],
            [
                'name' => 'Наталья Орлова',
                'phone' => '+7 (985) 555-66-77',
                'comment' => 'Хотим прийти на экскурсию в субботу',
                'status' => 'processing',
                'days_ago' => 5,
            ],
            [
                'name' => 'Павел Егоров',
                'phone' => '+7 (977) 888-99-00',
                'comment' => 'Интересует группа с логопедом',
                'status' => 'done',
                'days_ago' => 6,
            ],
            [
                'name' => 'Ирина Никитина',
                'phone' => '+7 (916) 123-45-67',
                'comment' => 'Расскажите, пожалуйста, о питании',
                'status' => 'new',
                'days_ago' => 7,
            ],
        ];

        foreach ($applications as $data) {
            Application::updateOrCreate(
                [
                    'phone' => $data['phone'],
                    'comment' => $data['comment'],
                ],
                [
                    'name' => $data['name'],
                    'status' => $data['status'],
                    'status_id' => $statuses[$data['status']]->id,
                    'created_at' => now()->subDays($data['days_ago']),
                    'updated_at' => now()->subDays($data['days_ago']),
                ],
            );
        }
    }
}
