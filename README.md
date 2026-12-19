# CodeStudy

Навчальний WEB-застосунок для запису на курси програмування. Курсовий проєкт на Laravel 12.

## Можливості

- Публічний каталог курсів, пошук та фільтрування.
- Реєстрація та вхід через Laravel Fortify.
- Особистий кабінет, подання і скасування заявок.
- Адміністративне керування курсами, заявками та статистикою.
- Контроль доступу за ролями, валідація полів і завантаження зображень.

## Стек

PHP 8.2+, Laravel 12, Blade, Tailwind CSS 4, Vite 7; MySQL або SQLite.

## Локальне встановлення (Windows PowerShell)

Потрібні PHP, Composer, Node.js (версія, сумісна з Vite 7), npm та MySQL або SQLite з відповідним драйвером PHP.

Після клонування репозиторію відкрийте PowerShell у папці проєкту:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database/database.sqlite -Force
php artisan migrate --seed
php artisan storage:link
npm ci
npm run build
php artisan serve
```

У браузері відкрийте http://127.0.0.1:8000.

За замовчуванням конфігурація прикладу використовує SQLite. Для MySQL створіть локальну порожню базу даних, змініть у файлі `.env` параметри `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` перед виконанням міграцій.

Демонстраційні облікові записи та курси створює `database/seeders/DatabaseSeeder.php`. Використовуйте їх виключно для локальної демонстрації, не в публічному розгортанні. Не публікуйте файл `.env` або локальну базу даних.

## Тестування

```powershell
php artisan test
```

Тести розташовані в `tests/Feature` та `tests/Unit`. У конфігурації автоматизованих тестів передбачена ізольована база SQLite в пам'яті. Результат виконання залежить від локального середовища; актуальний тестовий прогін під час цієї підготовки репозиторію не підтверджений.

## Структура

- `app/` — моделі, контролери, middleware та Fortify.
- `routes/` — маршрути застосунку.
- `resources/views/` — Blade-шаблони.
- `database/migrations/`, `database/seeders/` — схема та демодані.
- `tests/` — автоматизовані тести.

