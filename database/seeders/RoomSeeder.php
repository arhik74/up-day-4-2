<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        Room::create([
            'title' => 'Конференц-зал А',
            'type' => 'аудитория',
            'description' => 'Просторный зал для проведения конференций.',
            'capacity' => 100,
        ]);

        Room::create([
            'title' => 'Коворкинг «Старт»',
            'type' => 'коворкинг',
            'description' => 'Открытое пространство для небольших встреч.',
            'capacity' => 20,
        ]);

        Room::create([
            'title' => 'Кинозал «Премьера»',
            'type' => 'кинозал',
            'description' => 'Зал с проектором и качественным звуком.',
            'capacity' => 150,
        ]);

        User::create([
            'login'    => 'Admin26',
            'fio'      => 'Администратор системы',
            'phone'    => '+7 000 000-00-00',
            'email'    => 'admin@conference.ru',
            'password' => Hash::make('Demo20'),
        ]);
    }
}