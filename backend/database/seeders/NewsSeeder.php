<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Seed the application's news and categories.
     */
    public function run(): void
    {
        $categories = collect([
            'Праздник',
            'Мероприятие',
            'Творчество',
            'Спорт',
            'Проект',
            'Объявление',
        ])->mapWithKeys(fn (string $name): array => [
            $name => Category::firstOrCreate(['name' => $name]),
        ]);

        $news = [
            [
                'name' => 'Проект «Мир вокруг нас»',
                'description' => 'В октябре мы запустили проект «Мир вокруг нас». Дети отправились в увлекательное путешествие по окружающей природе: изучали растения, насекомых, птиц и явления природы, проводили мини-исследования и делились открытиями с друзьями.',
                'images' => '/images/news/world-around.png',
                'categories' => ['Проект'],
                'days_ago' => 2,
            ],
            [
                'name' => 'Осенний бал в саду',
                'description' => 'Яркий праздник с театральными костюмами, танцами и осенними поделками от наших малышей.',
                'images' => '/images/news/autumn-ball.png',
                'categories' => ['Праздник'],
                'days_ago' => 5,
            ],
            [
                'name' => 'День открытых дверей',
                'description' => 'Приглашаем родителей познакомиться с нашими воспитателями и посетить занятия вместе с детьми.',
                'images' => '/images/news/open-doors.png',
                'categories' => ['Мероприятие'],
                'days_ago' => 9,
            ],
            [
                'name' => 'Мастер-класс по лепке из глины',
                'description' => 'Совместно с приглашённым художником дети создали удивительные скульптуры из натуральной глины.',
                'images' => '/images/news/clay-workshop.png',
                'categories' => ['Творчество'],
                'days_ago' => 14,
            ],
            [
                'name' => 'Спортивный праздник «Зимние старты»',
                'description' => 'Весёлые эстафеты, прыжки в мешках и перетягивание каната — дети провели яркий спортивный день.',
                'images' => '/images/news/winter-sports.png',
                'categories' => ['Спорт'],
                'days_ago' => 20,
            ],
            [
                'name' => 'Новогодние украшения своими руками',
                'description' => 'Готовимся к Новому году! Дети мастерят гирлянды, снежинки и игрушки для украшения группы.',
                'images' => '/images/news/new-year-crafts.png',
                'categories' => ['Проект', 'Творчество'],
                'days_ago' => 27,
            ],
            [
                'name' => 'Новое меню и расписание питания',
                'description' => 'С ноября обновляем меню: добавили больше овощей, фруктов и блюд на пару. Расписание питания осталось прежним.',
                'images' => '/images/news/new-menu.png',
                'categories' => ['Объявление'],
                'days_ago' => 40,
            ],
        ];

        foreach ($news as $data) {
            $item = News::updateOrCreate(
                ['name' => $data['name']],
                [
                    'description' => $data['description'],
                    'images' => $data['images'],
                    'created_at' => now()->subDays($data['days_ago']),
                    'updated_at' => now()->subDays($data['days_ago']),
                ],
            );

            $item->categories()->sync(
                collect($data['categories'])
                    ->map(fn (string $name): int => $categories[$name]->id)
                    ->all(),
            );
        }
    }
}
