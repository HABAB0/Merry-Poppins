<?php

namespace Database\Seeders;

use App\Models\Group;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    /**
     * Seed the application's groups.
     */
    public function run(): void
    {
        foreach (['Малыши', 'Почемучки', 'Фантазёры', 'Знайки'] as $name) {
            Group::firstOrCreate(['name' => $name]);
        }
    }
}
