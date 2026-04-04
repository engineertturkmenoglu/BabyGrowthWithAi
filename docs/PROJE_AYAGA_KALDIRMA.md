# Projeyi Ayağa Kaldırma

Docker ile çalıştırmak için proje kökünde **`docker-compose.yml`** kullanılır (PHP 8.4-FPM, Nginx, MySQL 8.4).

## Gereksinimler

- Docker + Docker Compose eklentisi
- Proje kökünde `.env` (`cp .env.example .env` ve düzenle)

## .env (Docker)

- `DB_CONNECTION=mysql`, `DB_HOST=mysql`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `DB_ROOT_PASSWORD` — MySQL root (compose ile aynı)
- Docker Compose, `${APP_NAME}` gibi ifadeleri `.env` içinde sevmez; düz metin kullan
- `MAIL_FROM_ADDRESS=noreply@example.com` (fazladan tırnak yok)

## Başlatma

```bash
docker compose up -d --build
docker compose exec app composer install --no-dev --optimize-autoloader
docker compose --profile build run --rm node
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --force
```

## Yararlı komutlar

| İşlem | Komut |
|--------|--------|
| Durum | `docker compose ps` |
| Durdur | `docker compose down` |
| Artisan | `docker compose exec app php artisan ...` |
| Shell | `docker compose exec app sh` |

## Yerel geliştirme (Docker olmadan)

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
php artisan migrate
npm run dev
```

Başka terminalde: `php artisan serve`
