<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use App\Models\Application;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // Адміністратор
            $admin = User::firstOrCreate(
                ['email' => 'admin@codestudy.test'],
                [
                    'name' => 'Адміністратор',
                    'password' => Hash::make('AdminDemo2026!'),
                ]
            );

            $admin->forceFill(['role' => 'admin'])->save();

            // Звичайні користувачі
            $user1 = User::firstOrCreate(
                ['email' => 'student1@codestudy.test'],
                [
                    'name' => 'Олександр',
                    'password' => Hash::make('StudentDemo2026!'),
                ]
            );

            $user2 = User::firstOrCreate(
                ['email' => 'student2@codestudy.test'],
                [
                    'name' => 'Максим',
                    'password' => Hash::make('StudentDemo2026!'),
                ]
            );

            // Категорії
            $categories = [
                'web' => 'WEB-розроблення',
                'ai' => 'Штучний інтелект',
                'games' => 'Розроблення ігор',
                'mobile' => 'Мобільні застосунки',
                'basics' => 'Основи програмування',
            ];

            $categoryIds = [];

            foreach ($categories as $slug => $name) {
                $category = Category::firstOrCreate(
                    ['slug' => $slug],
                    ['name' => $name]
                );

                $categoryIds[$slug] = $category->id;
            }

            // Навчальні курси
            $courses = [
                ['Python з нуля', 'basics',
                 'Вивчення основ Python, змінних, циклів, функцій та алгоритмів.'],

                ['JavaScript для початківців', 'web',
                 'Основи JavaScript та створення інтерактивних вебсторінок.'],

                ['PHP та Laravel', 'web',
                 'Розроблення серверної частини сучасних WEB-застосунків.'],

                ['Основи C++', 'basics',
                 'Вивчення синтаксису C++, функцій, масивів та класів.'],

                ['Java з нуля', 'basics',
                 'Основи об’єктно-орієнтованого програмування мовою Java.'],

                ['C# та Unity', 'games',
                 'Створення комп’ютерних ігор за допомогою C# та Unity.'],

                ['Машинне навчання на Python', 'ai',
                 'Основи машинного навчання та побудова моделей прогнозування.'],

                ['Розроблення Android-застосунків', 'mobile',
                 'Створення мобільних застосунків за допомогою Kotlin.'],

                ['Основи Swift', 'mobile',
                 'Вивчення мови Swift для розроблення застосунків iOS.'],

                ['TypeScript для WEB', 'web',
                 'Типізація JavaScript та розроблення структурованого коду.'],

                ['Аналіз даних на Python', 'ai',
                 'Обробка та візуалізація даних за допомогою Python.'],

                ['Розроблення ігор на C++', 'games',
                 'Основи програмування ігрової логіки мовою C++.'],

                ['Основи Go', 'basics',
                 'Вивчення синтаксису Go та створення серверних програм.'],

                ['Програмування на Rust', 'basics',
                 'Основи безпечного системного програмування мовою Rust.'],

                ['Вступ до SQL', 'web',
                 'Робота з реляційними базами даних та SQL-запитами.'],
            ];

            $items = [];

            foreach ($courses as $index => $course) {

                $status = match (true) {
                    $index < 12 => 'published',
                    $index < 14 => 'draft',
                    default => 'archived',
                };

                $items[] = Item::firstOrCreate(
                    ['title' => $course[0]],
                    [
                        'category_id' => $categoryIds[$course[1]],
                        'created_by' => $admin->id,
                        'description' => $course[2],
                        'starts_at' => now()->addDays(7 + $index),
                        'ends_at' => now()->addDays(37 + $index),
                        'capacity' => $index === 0 ? 2 : 25,
                        'status' => $status,
                    ]
                );
            }

            // 10 активних заявок
            for ($i = 0; $i < 5; $i++) {
                foreach ([$user1, $user2] as $user) {
                    Application::updateOrCreate(
                        [
                            'user_id' => $user->id,
                            'item_id' => $items[$i]->id,
                        ],
                        ['status' => 'active']
                    );
                }
            }

            // 2 скасовані заявки
            foreach ([$user1, $user2] as $user) {
                Application::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'item_id' => $items[5]->id,
                    ],
                    ['status' => 'cancelled']
                );
            }
        });
    }
}
