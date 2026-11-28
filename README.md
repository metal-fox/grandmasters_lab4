# Гроссмейстеры — лабораторная работа №4 (Laravel Auth)

Многопользовательская версия каталога гроссмейстеров.

## Что реализовано

- Laravel Breeze: регистрация, вход, профиль (шаблоны переделаны на Bootstrap).
- Миграции: `user_id` в `grandmasters`, `username` и `is_admin` в `users`.
- Страница всех пользователей и страница пользователя по username: `/users/{username}`.
- Права доступа: Gates (`AppServiceProvider`), проверки в контроллере и маршрутах, события модели (`Grandmaster::booted()`), кнопки через `@can`.
- Soft Deletes: автор удаляет мягко, администратор восстанавливает или удаляет навсегда.

Тестовые пользователи (пароль `password`): `arina@example.com` (администратор), `magnus@example.com`, `judit@example.com`.

## Запуск

```
composer install
npm install
npm run dev
php artisan storage:link
php artisan migrate
php artisan serve
```

Сайт: http://127.0.0.1:8000
