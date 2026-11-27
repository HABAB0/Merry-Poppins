<?php

namespace Database\Seeders;

use App\Models\Commentary;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentarySeeder extends Seeder
{
    /**
     * Seed the application's commentaries.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);

        $users = User::query()
            ->whereIn('login', ['admin', 'teacher', 'parent'])
            ->get()
            ->keyBy('login');

        $commentaries = [
            [
                'login' => 'parent',
                'text' => 'Ходим в «Мэри Поппинс» второй год. Воспитатели очень внимательные, ребёнок бежит в садик с удовольствием. Отдельное спасибо за творческие занятия!',
                'rating' => 5,
                'days_ago' => 2,
            ],
            [
                'login' => 'parent',
                'text' => 'Отличный детский сад. Чисто, уютно, много развивающих игр. Очень удобно, что есть группа полного дня.',
                'rating' => 5,
                'days_ago' => 4,
            ],
            [
                'login' => 'parent',
                'text' => 'В целом всё нравится, но хотелось бы больше информации о питании в течение дня. В остальном — прекрасный коллектив.',
                'rating' => 4,
                'days_ago' => 7,
            ],
            [
                'login' => 'parent',
                'text' => 'К сожалению, не смогли попасть в группу из-за отсутствия мест. Надеемся на расширение.',
                'rating' => 2,
                'days_ago' => 12,
            ],
            [
                'login' => 'teacher',
                'text' => 'Работаю в садике уже третий год. Дружный коллектив, интересные занятия и внимательное отношение к каждому ребёнку.',
                'rating' => 5,
                'days_ago' => 16,
            ],
            [
                'login' => 'admin',
                'text' => 'Спасибо родителям за тёплые отзывы. Мы обязательно учтём пожелания по меню и расписанию питания.',
                'rating' => 5,
                'days_ago' => 21,
            ],
            [
                'login' => 'parent',
                'text' => 'Занятия нравятся, но расписание иногда меняется в последний момент. Хотелось бы получать уведомления заранее.',
                'rating' => 3,
                'days_ago' => 25,
            ],
            [
                'login' => 'parent',
                'text' => 'К сожалению, прогулки часто отменяются из-за погоды, а альтернативных занятий внутри помещения почти нет. Надеемся, что ситуация изменится.',
                'rating' => 1,
                'days_ago' => 30,
            ],
        ];

        foreach ($commentaries as $data) {
            Commentary::updateOrCreate(
                ['text' => $data['text']],
                [
                    'user_id' => $users[$data['login']]->id,
                    'rating' => $data['rating'],
                    'created_at' => now()->subDays($data['days_ago']),
                    'updated_at' => now()->subDays($data['days_ago']),
                ],
            );
        }
    }
}
