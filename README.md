# Телефонна книга (Test Task)

Веб-застосунок на **PHP 8+**, **MySQL**, **jQuery (AJAX)** без використання PHP-фреймворків.

## Реалізовано

- Реєстрація користувача:
  - логін (латиниця/цифри, до 16 символів),
  - email (валідація формату),
  - пароль (мінімум 6, великі/малі літери + цифри).
- Авторизація по **JWT токену** (token у HttpOnly cookie).
- Особиста телефонна книга для кожного користувача.
- CRUD для контактів:
  - список,
  - додавання (через AJAX без перезавантаження),
  - перегляд,
  - редагування,
  - видалення (AJAX).
- Завантаження зображення контакту:
  - тільки jpeg/png,
  - до 5 МБ.
- PDO + prepared statements.
- Архітектурний підхід: Front Controller + MVC.

## Структура проекту

```text
public/          # index.php, assets, uploads, .htaccess
src/
  Core/          # App, Router, View, Validator, Database
  Controller/    # AuthController, ContactController
  Repository/    # UserRepository, ContactRepository
  Service/       # AuthService, JwtService
  Middleware/    # AuthMiddleware
templates/       # php-шаблони сторінок
config/          # app.php
migrations/      # SQL для створення таблиць
```

## Вимоги

- PHP 8.1+ (рекомендовано 8.2+)
- MySQL 5.7+ / 8+
- Apache з mod_rewrite

## Налаштування

1. Скопіюйте проект у веб-директорію (наприклад, `OSPanel/domains/test1`).
2. Створіть БД (наприклад, `phonebook`).
3. Імпортуйте SQL:
   - файл: `migrations/001_create_tables.sql`
4. Налаштуйте підключення до БД у `config/app.php`.
5. Змініть JWT secret у `config/app.php`:
   - `jwt.secret` має бути випадковим довгим ключем.
6. Встановіть автозавантаження Composer:

```bash
php composer.phar dump-autoload
```

7. Document root має вказувати на папку `public/`.

## Маршрути

- `GET /` або `GET /login` — сторінка входу
- `POST /login` — вхід
- `GET /register` — сторінка реєстрації
- `POST /register` — реєстрація
- `POST /logout` — вихід
- `GET /contacts` — список контактів
- `POST /contacts` — створення контакту (AJAX/звичайний POST)
- `GET /contacts/{id}` — перегляд
- `GET /contacts/{id}/edit` — форма редагування
- `POST /contacts/{id}/update` — оновлення
- `POST /contacts/{id}/delete` — видалення (AJAX/звичайний POST)

## Безпека

- Хешування паролів через `password_hash`.
- JWT підпис HMAC-SHA256.
- HttpOnly cookie для токена.
- Валідація вхідних даних на бекенді.
- Prepared statements (PDO) проти SQL injection.
- Екранування виводу у шаблонах (`htmlspecialchars`).

