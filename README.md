Ось переклад вашого README на українську мову:

---

# Скорочувач URL — посібник з проекту

Це Laravel-додаток для скорочення посилань з веб-інтерфейсом та JSON API. У репозиторії також є docker-оточення (Nginx, PHP-FPM, Postgres) і стек спостереження (Loki + Promtail + Grafana) для логів.

## Зміст
- Що робить проект
- Швидкий старт (Docker)
- Змінні середовища
- Структура каталогів (де що знаходиться)
- Основні маршрути (Web + API)
- Логування та спостереження (Loki/Grafana)
- Міграції/схема БД
- Тестування
- Корисні команди

---

## Що робить проект
- Приймає «довге» посилання і створює короткий код (за замовчуванням 8 символів), опціонально — з датою закінчення.
- Видає коротке посилання формату: `http://HOST/s/{code}`.
- Переадресовує за коротким посиланням на початкову адресу й враховує кліки.
- Надає статистику за посиланням (кількість кліків, дати створення/закінчення, оригінальний URL).

---

## Швидкий старт (Docker)
Потрібні Docker і Docker Compose.

1. Скопіюйте змінні середовища для додатку:
    - У каталозі `application` використовуйте `.env` (він уже може бути підготовлений у репо). Перевірте блоки підключення до Postgres.

2. Підніміть стек:
    - У корені репозиторію:
      ```bash
      docker compose up -d --build
      ```

3. Встановіть залежності і прогоніть міграції (всередині контейнера PHP):
    - Встановлення пакетів Composer і міграції (один раз):
      ```bash
      docker compose exec php composer install
      docker compose exec php php artisan key:generate
      docker compose exec php php artisan migrate --force
      ```

4. Відкрийте додаток:
    - Веб-інтерфейс: http://localhost:8080/
    - Grafana: http://localhost:3000/ (логін: admin, пароль: admin)

База даних доступна на `localhost:5432` (user/db/password: `laravel`).

---

## Змінні середовища
Ключові параметри в `application/.env`:
- Підключення до БД (Postgres):
    - `DB_CONNECTION=pgsql`
    - `DB_HOST=postgres`
    - `DB_PORT=5432`
    - `DB_DATABASE=laravel`
    - `DB_USERNAME=laravel`
    - `DB_PASSWORD=laravel`
- Додаток:
    - `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL` (наприклад, `http://localhost:8080`).

Docker-compose також пробрасує ці значення в контейнер `php`.

---

## Структура каталогів (де що знаходиться)
Нижче перелічені основні каталоги в `application` і їхнє призначення.

- `app/` — прикладний код Laravel.
    - `Http/Controllers/Api/ShortenedUrlController.php` — контролер API для створення посилання, редиректу і статистики.
    - `Http/Requests/StoreShortenedUrlRequest.php` — валідація вхідних даних при створенні короткого посилання.
    - `Http/Resources/ShortenedUrlResource.php` — формат відповіді API.
    - `Models/ShortenedUrl.php` — Eloquent-модель короткого посилання.
    - `Events/ShortenedUrlCreated.php` — подія після створення посилання.
    - `Listeners/ShortenedUrlCreatedListener.php` — обробник події (логування/реакції).
    - `Services/Interfaces/ShortUrlServiceInterface.php` — контракт сервісу.
    - `Services/Implementation/ShortUrlService.php` — бізнес-логіка: генерація коду, створення URL, інкремент кліків.
    - `Repositories/...` — абстракції/реалізація доступу до даних (інтерфейси та конкретні репозиторії для `ShortenedUrl`).
    - `Providers/AppServiceProvider.php` — DI-прив’язки, реєстрація сервісів.
    - `Providers/AppRepositoryProvider.php` — DI-прив’язки репозиторіїв (якщо використовується).

- `bootstrap/` — завантаження фреймворку, кеш-файли.

- `config/` — конфігураційні файли Laravel і пакетів.

- `database/`
    - `migrations/2025_10_28_153746_create_shortened_urls_table.php` — міграція таблиці коротких посилань.
    - `seeders/` — сіди (якщо є).

- `public/` — публічна директорія веб-сервера (вхідна точка `index.php`).

- `resources/` — фронтенд-ресурси і шаблони Blade.
    - `views/layouts/app.blade.php` — базовий макет.
    - `views/shorten-form.blade.php` — форма створення короткого посилання.
    - `views/stats.blade.php` — сторінка зі статистикою за кодом.

- `routes/`
    - `web.php` — веб-маршрути (сторінка форми, сторінка статистики, редирект `/s/{code}`).
    - `api.php` — API-маршрути (`/api/shorten/create`, `/api/stats/{code}`) з обмеженням за RPS.

- `storage/` — логи, кеші, завантажені файли.
    - `logs/laravel-*.log` — текстові логи додатку (збираються Promtail → Loki).

- `tests/` — модульні/фічер-тести Laravel.

- `vendor/` — залежності Composer.

Сервісна інфраструктура в корені репозиторію:
- `docker-compose.yml` — описує сервіси: `nginx`, `php`, `postgres`, `loki`, `promtail`, `grafana`.
- `docker/` — конфігурації контейнерів:
    - `nginx/default.conf` — конфіг веб-сервера.
    - `php/Dockerfile` — середовище PHP-FPM.
    - `promtail/promtail-config.yml` — збір логів додатку.
    - `grafana/provisioning/` — попереднє налаштування datasources і dashboards (підключення до Loki).
- `documentation/shorten-create-bpmn.puml` — діаграма BPMN процесу створення короткого посилання (PlantUML).

---

## Основні маршрути

### Web
- `GET /` — форма створення короткого посилання (Blade-сторінка).
- `GET /stats/{code}` — сторінка зі зведеною статистикою за посиланням.
- `GET /s/{code}` — редирект за коротким посиланням (облік кліка й перевірка на закінчення).

### API (JSON)
Група маршрутів з обмеженням: `throttle:15,1` (не більше 15 запитів за хвилину з одного клієнта).

- `POST /api/shorten/create`
    - Тіло (JSON): `{ "url": "https://example.com  ", "expires_at": "2025-12-31T23:59:59" }` (expires_at — опціонально, ISO-8601 або сумісна дата/час)
    - Відповідь 201: дані створеного запису (короткий код і посилання).

- `GET /api/stats/{code}`
    - Відповідь 200: статистика за вказаним кодом (кліки, дати, оригінальний URL тощо).

Приклад cURL:
```bash
curl -X POST http://localhost:8080/api/shorten/create \
  -H "Content-Type: application/json" \
  -d '{"url":"https://example.com  ","expires_at":"2025-12-31T23:59:59"}'

curl http://localhost:8080/api/stats/ABCDEFGH
```

---

Додано до розділу "Логування та спостереження":

---

## Логування та спостереження
- Додаток пише логи в `application/storage/logs/laravel-*.log` через стандартний Laravel-логер.
- Promtail читає логи з тому `./application/storage/logs` і відправляє їх у Loki.
- Grafana вже сконфігурована через `docker/grafana/provisioning` для підключення до Loki. Відкрийте Grafana на `http://localhost:3000`, datasource Loki буде доступний відразу.

Корисно для пошуку проблем, відстеження подій (`ShortenedUrlCreated`), помилок у сервісі `ShortUrlService` тощо.

В папці `examples` можна подивитися скріншоти роботи Grafana для відстеження помилок:
- **Скрін 1:** Показані лише логи з каналу INFO.
- **Скрін 2:** Загальна агрегація логів.
- **Скрін 3:** Приклад логів із контейнера `nginx`. Також є логи для інших контейнерів, які можна подивитися в Grafana (`php`, `postgres`, `loki`, `promtail`).

---

## Міграції/схема БД
Основна таблиця: `shortened_urls` (див. міграцію `database/migrations/...create_shortened_urls_table.php`).
Типові поля:
- `id`
- `original_url` — початкове посилання
- `short_code` — унікальний короткий код
- `clicks` — лічильник переходів
- `expires_at` — дата закінчення (nullable)
- `created_at`, `updated_at`

Виконання міграцій:
```bash
docker compose exec php php artisan migrate --force
```

---

## Тестування
Запуск тестів Laravel:
```bash
docker compose exec php php artisan test
# або
docker compose exec php ./vendor/bin/phpunit
```

---

## Корисні команди
- Очищення кешів:
  ```bash
  docker compose exec php php artisan optimize:clear
  ```
- Міграції:
  ```bash
  docker compose exec php php artisan migrate
  docker compose exec php php artisan migrate:rollback
  ```
- Доступ до контейнера PHP:
  ```bash
  docker compose exec -it php sh
  ```

---

## Як це працює (потік)
1. Користувач відправляє URL (і, опціонально, `expires_at`).
2. `ShortUrlService` генерує унікальний `short_code`, створює запис через репозиторій у транзакції.
3. Тригериться подія `ShortenedUrlCreated` (у проді можна винести в чергу).
4. За `GET /s/{code}` додаток перевіряє, чи не закінчилася дія посилання, інкрементує `clicks` і робить редирект на `original_url`.
5. Статистика доступна через `GET /api/stats/{code}` або сторінку `/stats/{code}`.