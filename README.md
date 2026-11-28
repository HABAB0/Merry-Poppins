## Запуск через Docker (рекомендуемый)

Нужны Docker Desktop и Docker Compose. Локально PHP, Composer и Node **не нужны** — всё ставится и собирается внутри образов.

1. Подготовьте `.env` (при первом запуске):

   ```powershell
   cd deploy
   Copy-Item .env.example .env
   ```

   В `deploy/.env` можно поменять порт сайта (`APP_PORT`) и пароли БД. Значения по умолчанию подходят для локальной разработки.

2. Соберите и поднимите контейнеры:

   ```powershell
   docker compose up -d --build
   ```

   При сборке `deploy/backend/Dockerfile` делает `composer install` и `npm ci && npm run build`, а при старте контейнера `entrypoint.sh` ждёт MySQL и выполняет `php artisan migrate --force`.

3. Откройте сайт: **http://localhost** (или `http://localhost:$APP_PORT`, если поменяли порт).

   phpMyAdmin: **http://localhost:8080**, сервер БД `db`, логин/пароль из `deploy/.env`.

4. Опционально, один раз залейте тестовые данные:

   ```powershell
   docker compose exec backend php artisan db:seed --force
   ```

> Важно: не открывайте `http://localhost:5173` и не запускайте `npm run dev` вместе с Docker. Порт Vite отдаёт только пустой `index.html`; страницы Inertia существуют только в ответе Laravel. Dev-сервер ещё создаёт `backend/public/hot` и ломает прод-ассеты.


## Локальная разработка без Docker

Потребуется PHP 8.3+, Composer и Node 22+.

```powershell
cd backend
composer install
Copy-Item .env.example .env
php artisan key:generate
# для SQLite: создайте файл БД и укажите DB_CONNECTION=sqlite, SESSION_DRIVER=file в backend/.env
php artisan migrate
php artisan serve

# в другом терминале
cd frontend
npm ci
npm run dev
```

Открывайте **http://localhost:8000** (адрес Laravel), а не порт Vite. Не используйте этот режим одновременно с запущенным Docker-стеком.

## Структура deploy/

- `docker-compose.yml` — nginx, Laravel (PHP-FPM), MySQL, phpMyAdmin;
- `backend/Dockerfile` — двухэтапная сборка: Vite-ассеты + PHP-приложение с `vendor/`;
- `backend/entrypoint.sh` — генерация `APP_KEY`, ожидание БД и миграции;
- `nginx/default.conf` — проксирование PHP-FPM и раздача статики из `public/`;
- `.env.example` — шаблон переменных окружения.