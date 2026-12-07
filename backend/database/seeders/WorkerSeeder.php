<?php

namespace Database\Seeders;

use App\Models\Worker;
use App\Models\WorkerStatus;
use Illuminate\Database\Seeder;

class WorkerSeeder extends Seeder
{
    public function run(): void
    {
        $active = WorkerStatus::query()->firstOrCreate(['name' => 'active']);
        $vacation = WorkerStatus::query()->firstOrCreate(['name' => 'vacation']);

        $workers = [
            [
                'status_id' => $active->id,
                'name' => 'Анна',
                'surname' => 'Воронова',
                'patronymic' => 'Сергеевна',
                'experience' => 18,
                'post' => 'Руководитель центра',
                'certificates' => 'Педагогика и психология дошкольного образования; Управление образовательной организацией.',
            ],
            [
                'status_id' => $active->id,
                'name' => 'Елена',
                'surname' => 'Соколова',
                'patronymic' => 'Игоревна',
                'experience' => 12,
                'post' => 'Старший воспитатель',
                'certificates' => 'Дошкольная педагогика; Современные ФГОС-практики.',
            ],
            [
                'status_id' => $active->id,
                'name' => 'Мария',
                'surname' => 'Козлова',
                'patronymic' => 'Андреевна',
                'experience' => 8,
                'post' => 'Воспитатель',
                'certificates' => 'Развитие речи детей 3-7 лет.',
            ],
            [
                'status_id' => $vacation->id,
                'name' => 'Дарья',
                'surname' => 'Григорьева',
                'patronymic' => 'Павловна',
                'experience' => 10,
                'post' => 'Логопед',
                'certificates' => 'Логопедия; Сенсорная интеграция.',
            ],
            [
                'status_id' => $active->id,
                'name' => 'Светлана',
                'surname' => 'Романова',
                'patronymic' => 'Олеговна',
                'experience' => 9,
                'post' => 'Педагог-психолог',
                'certificates' => 'Детская практическая психология.',
            ],
            [
                'status_id' => $active->id,
                'name' => 'Ольга',
                'surname' => 'Мельникова',
                'patronymic' => 'Викторовна',
                'experience' => 7,
                'post' => 'Музыкальный руководитель',
                'certificates' => 'Музыкальное воспитание дошкольников.',
            ],
        ];

        foreach ($workers as $worker) {
            Worker::query()->updateOrCreate(
                [
                    'name' => $worker['name'],
                    'surname' => $worker['surname'],
                    'post' => $worker['post'],
                ],
                $worker,
            );
        }
    }
}
