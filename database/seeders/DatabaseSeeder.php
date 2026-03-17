<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Очищаем таблицы перед заполнением (опционально)
        // DB::table('users')->truncate();
        // DB::table('brigades')->truncate();
        // DB::table('settings')->truncate();

        // Создание пользователей
        DB::table('users')->insert([
            [
                'fio' => 'Администратор Системы',
                'username' => 'admin',
                'email' => 'admin@spvodokanal.ru',
                'phone' => '+7 (999) 123-45-67',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'fio' => 'Диспетчер Иванов И.И.',
                'username' => 'dispatcher',
                'email' => 'dispatcher@spvodokanal.ru',
                'phone' => '+7 (999) 123-45-68',
                'password' => Hash::make('disp123'),
                'role' => 'dispatcher',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'fio' => 'Петров Петр Петрович',
                'username' => 'user',
                'email' => 'user@example.com',
                'phone' => '+7 (999) 123-45-69',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Создание бригад
        DB::table('brigades')->insert([
            [
                'name' => 'Бригада №1',
                'members' => json_encode(['Иванов А.А. (мастер)', 'Петров Б.Б.', 'Сидоров В.В.']),
                'contacts' => '+7 (999) 111-11-11',
                'qualification' => 'Высшая категория',
                'specialization' => 'Все виды работ',
                'status' => 'free',
                'location' => 'ул. Центральная, 1',
                'latitude' => 56.3098,
                'longitude' => 38.1356,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Бригада №2',
                'members' => json_encode(['Кузнецов Г.Г. (мастер)', 'Николаев Д.Д.', 'Федоров Е.Е.']),
                'contacts' => '+7 (999) 222-22-22',
                'qualification' => 'Первая категория',
                'specialization' => 'Водопроводные сети',
                'status' => 'free',
                'location' => 'ул. Ленина, 15',
                'latitude' => 56.3120,
                'longitude' => 38.1400,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Создание настроек
        DB::table('settings')->insert([
            [
                'key' => 'system_name',
                'value' => 'МУП «Водоканал» Сергиев Посад',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'system_email',
                'value' => 'info@spvodokanal.ru',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'system_phone',
                'value' => '+7 (499) 302-32-24',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
