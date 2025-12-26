<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Создаем администратора
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Администратор',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        $categories = [
            'Программирование',
            'Дизайн',
            'Маркетинг',
            'Бизнес',
            'Образование',
            'Технологии',
            'Разное'
        ];

        foreach ($categories as $title) {
            Category::firstOrCreate(
                ['title' => $title]
            );
        }
        echo "\n";

        // Создаем теги
        $tags = [
            'PHP',
            'Laravel',
            'JavaScript',
            'Vue.js',
            'React',
            'HTML/CSS',
            'Python',
            'Java',
            'C#',
            'Базы данных',
            'Git',
            'Мобильная разработка',
            'Веб-разработка',
            'UI/UX',
            'Figma',
            'Photoshop',
            'SEO',
            'Соцсети',
            'Копирайтинг',
            'Аналитика',
            'Стартапы',
            'Финансы',
            'Карьера',
            'Обучение',
            'Онлайн-курсы',
            'ИТ-новости',
            'Гаджеты',
            'ЗОЖ',
            'Спорт',
            'Питание',
            'Путешествия',
            'Отзывы',
            'Книги',
            'Фильмы',
            'Музыка',
            'Искусство',
            'Мотивация',
            'Продуктивность',
            'Время',
            'Советы',
            'Обзоры',
            'Туториалы',
            'Новичкам',
            'Продвинутым',
            'Интервью',
            'Кейсы',
            'Тренды'
        ];

        echo "Созданы теги:\n";
        foreach ($tags as $tagTitle) {
            $tag = Tag::firstOrCreate(['title' => $tagTitle]);
            echo "- {$tagTitle}\n";
        }

        echo "\nСидирование завершено успешно!\n";
    }
}
