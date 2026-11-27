<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\Kid;
use App\Models\PricingPlan;
use App\Models\User;
use Illuminate\Database\Seeder;

class KidSeeder extends Seeder
{
    /**
     * Seed the application's kids.
     */
    public function run(): void
    {
        $groups = collect(['Малыши', 'Почемучки', 'Фантазёры', 'Знайки'])
            ->mapWithKeys(fn (string $name): array => [
                $name => Group::firstOrCreate(['name' => $name]),
            ]);

        $plans = collect([
            '3-4 года' => ['age' => '3-4 года', 'time' => '3 раза в неделю', 'price' => 3200],
            '4-5 лет' => ['age' => '4-5 лет', 'time' => '3 раза в неделю', 'price' => 3500],
            '5-6 лет' => ['age' => '5-6 лет', 'time' => '4 раза в неделю', 'price' => 3900],
            '6-7 лет' => ['age' => '6-7 лет', 'time' => '4 раза в неделю', 'price' => 4200],
        ])->mapWithKeys(fn (array $data, string $name): array => [
            $name => PricingPlan::firstOrCreate(['name' => $name], [
                'age' => $data['age'],
                'time' => $data['time'],
                'price' => $data['price'],
                'advantages' => null,
            ]),
        ]);

        $parents = User::query()
            ->whereHas('role', fn ($query) => $query->where('name', 'parent'))
            ->orderBy('created_at')
            ->get();

        $kids = [
            [
                'id' => '11111111-1111-4111-8111-111111111101',
                'name' => 'София',
                'surname' => 'Иванова',
                'patronymic' => 'Алексеевна',
                'birth_date' => '2022-05-14',
                'group' => 'Почемучки',
                'plan' => '4-5 лет',
            ],
            [
                'id' => '11111111-1111-4111-8111-111111111102',
                'name' => 'Артём',
                'surname' => 'Морозов',
                'patronymic' => 'Игоревич',
                'birth_date' => '2021-09-02',
                'group' => 'Фантазёры',
                'plan' => '5-6 лет',
            ],
            [
                'id' => '11111111-1111-4111-8111-111111111103',
                'name' => 'Милана',
                'surname' => 'Кузнецова',
                'patronymic' => 'Андреевна',
                'birth_date' => '2023-02-18',
                'group' => 'Малыши',
                'plan' => '3-4 года',
            ],
            [
                'id' => '11111111-1111-4111-8111-111111111104',
                'name' => 'Максим',
                'surname' => 'Фёдоров',
                'patronymic' => 'Павлович',
                'birth_date' => '2020-11-07',
                'group' => 'Знайки',
                'plan' => '6-7 лет',
            ],
            [
                'id' => '11111111-1111-4111-8111-111111111105',
                'name' => 'Полина',
                'surname' => 'Орлова',
                'patronymic' => 'Викторовна',
                'birth_date' => '2022-08-23',
                'group' => 'Почемучки',
                'plan' => '4-5 лет',
            ],
            [
                'id' => '11111111-1111-4111-8111-111111111106',
                'name' => 'Даниил',
                'surname' => 'Егоров',
                'patronymic' => 'Сергеевич',
                'birth_date' => '2021-04-12',
                'group' => 'Фантазёры',
                'plan' => '5-6 лет',
            ],
            [
                'id' => '11111111-1111-4111-8111-111111111107',
                'name' => 'Вероника',
                'surname' => 'Белова',
                'patronymic' => 'Романовна',
                'birth_date' => '2023-06-30',
                'group' => 'Малыши',
                'plan' => '3-4 года',
            ],
            [
                'id' => '11111111-1111-4111-8111-111111111108',
                'name' => 'Тимур',
                'surname' => 'Вавилов',
                'patronymic' => 'Олегович',
                'birth_date' => '2020-03-15',
                'group' => 'Знайки',
                'plan' => '6-7 лет',
            ],
        ];

        foreach ($kids as $index => $data) {
            $kid = Kid::updateOrCreate(
                ['id' => $data['id']],
                [
                    'group_id' => $groups[$data['group']]->id,
                    'pricing_plans_id' => $plans[$data['plan']]->id,
                    'name' => $data['name'],
                    'surname' => $data['surname'],
                    'patronymic' => $data['patronymic'],
                    'birth_date' => $data['birth_date'],
                ],
            );

            $parent = $parents->isNotEmpty() ? $parents[$index % $parents->count()] : null;

            $kid->users()->sync($parent ? [$parent->id] : []);
        }
    }
}
