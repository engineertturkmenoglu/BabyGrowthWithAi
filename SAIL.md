# OrbStack + Laravel Sail

Projeyi OrbStack ve Laravel Sail ile çalıştırma.

## Gereksinimler

- [OrbStack](https://orbstack.dev) yüklü ve çalışır durumda (Docker uyumlu)
- Proje `.env` dosyası Sail için ayarlı (zaten yapıldı: `DB_HOST=mysql`, `DB_PASSWORD=password`)

## Projeyi başlatma

**1. OrbStack’in açık olduğundan emin olun** (menü çubuğunda OrbStack ikonu).

**2. Tek komutla başlatın:**

```bash
./bin/up
```

Bu komut container’ları build eder ve arka planda çalıştırır.

**Alternatif – Sail wrapper ile:**

```bash
./vendor/bin/sail up -d --build
```

**3. İlk seferde migration çalıştırın:**

```bash
docker compose exec laravel.test php artisan migrate --force
```

**4. Uygulamayı açın:**

- Uygulama: **http://localhost:8000**
- Vite (geliştirme): http://localhost:5173

## Yararlı komutlar

| Komut | Açıklama |
|-------|----------|
| `docker compose ps` | Container durumları |
| `docker compose logs -f` | Canlı loglar |
| `docker compose exec laravel.test php artisan migrate` | Migration |
| `docker compose exec laravel.test php artisan tinker` | Tinker |
| `./vendor/bin/sail shell` | Container içinde shell |
| `docker compose down` | Container’ları durdur |
| `docker compose down -v` | Container + volume’ları sil (MySQL verisi gider) |

## Sorun giderme

- **“Docker is not running”** → OrbStack’i açın.
- **Port 8000 meşgul** → `.env` içinde `APP_PORT=8001` (veya boş bir port) deneyin.
- **MySQL bağlantı hatası** → Container’ların ayağa kalkması 20–30 saniye sürebilir; bir süre sonra tekrar migration çalıştırın.
