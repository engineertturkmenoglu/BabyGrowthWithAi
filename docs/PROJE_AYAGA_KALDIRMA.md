# Projeyi Ayağa Kaldırma – Tüm Adımlar

OrbStack + Laravel Sail ile bir projeyi sıfırdan çalıştırmak için gereken adımlar.

---

## 1. Gereksinimler

- **OrbStack** yüklü ve çalışır durumda (menü çubuğunda OrbStack ikonu)
- Proje dizininde **Laravel Sail** kurulu (`composer.json` içinde `laravel/sail`)

---

## 2. Proje Dizinine Geç

```bash
cd /path/to/proje-adi
# Örnek:
cd ~/Desktop/Projects/BabyGrowthWithAi
```

---

## 3. Ortam Dosyası (.env)

- `.env` dosyası olmalı (yoksa: `cp .env.example .env`)
- **Sail + MySQL** kullanıyorsan:
  - `DB_CONNECTION=mysql`
  - `DB_HOST=mysql`
  - `DB_PASSWORD=password` (veya senin belirlediğin)
  - `APP_PORT=80` (veya başka projeyle çakışmıyorsa 8081, 8080 vb.)
- **Özel domain** (OrbStack label) kullanacaksan:
  - `APP_URL=http://project.proje-adi.local` (port 80 ise)
  - veya `APP_URL=http://project.proje-adi.local:8081` (farklı port ise)

---

## 4. Docker Compose / Sail Yapılandırması

- Proje kökünde **compose.yaml** veya **docker-compose.yml** olmalı.
- Yoksa Sail ile oluştur:
  ```bash
  php artisan sail:install
  ```
  (İstersen `--no-interaction --with=mysql` vb. kullan.)
- **Port çakışması** varsa (başka proje 80 veya 5173 kullanıyorsa):
  - `.env`: `APP_PORT=8081` (veya boş bir port)
  - `.env`: `VITE_PORT=5174` (Vite için farklı port)
- **Özel domain** için compose’ta servise label ekle:
  ```yaml
  labels:
    - dev.orbstack.domains=project.proje-adi.local
  ```

---

## 5. Sail Script CRLF Düzeltmesi (Gerekirse)

`sail` çalıştırınca `bash\r: No such file or directory` alıyorsan:

```bash
sed -i '' 's/\r$//' vendor/laravel/sail/bin/sail
```

İstersen tüm Sail scriptlerini düzelt:

```bash
for f in vendor/laravel/sail/runtimes/*/start-container vendor/laravel/sail/database/mysql/create-testing-database.sh; do
  [ -f "$f" ] && sed -i '' 's/\r$//' "$f"
done
```

---

## 6. Container’ları Başlat

```bash
# Proje dizininde
sail up -d --build
```

veya Sail çalışmıyorsa:

```bash
export WWWUSER=$(id -u) WWWGROUP=$(id -g)
docker compose up -d --build
```

İlk build birkaç dakika sürebilir.

---

## 7. Veritabanı Migration

Container’lar ayakta olduktan sonra:

```bash
sail artisan migrate --force
# veya
docker compose exec laravel.test php artisan migrate --force
```

(Servis adı farklıysa, örn. `project.bilet-takas`, `laravel.test` yerine onu yaz.)

---

## 8. Seeder’lar (İsteğe Bağlı)

Demo veya test verisi için:

```bash
sail artisan db:seed --force
# veya
docker compose exec laravel.test php artisan db:seed --force
```

---

## 9. Uygulamaya Erişim

- **Port ile:** `http://localhost:8000` (veya `.env`’deki `APP_PORT`)
- **Özel domain (OrbStack):** `http://project.proje-adi.local` (port 80 ise) veya `http://project.proje-adi.local:8081` (farklı port ise)

---

## 10. Yararlı Komutlar

| Amaç | Komut |
|------|--------|
| Container’ları durdur | `sail down` veya `docker compose down` |
| Logları izle | `docker compose logs -f` |
| Container durumu | `docker compose ps` |
| Artisan | `sail artisan ...` veya `docker compose exec laravel.test php artisan ...` |
| Shell | `sail shell` |
| Ağ/container takılı kaldıysa | `docker rm -f <container_adı>` sonra `docker network rm <ag_adi>` |

---

## Özet Checklist

- [ ] OrbStack açık
- [ ] Proje dizininde `cd`
- [ ] `.env` var ve DB_*, APP_PORT, APP_URL doğru
- [ ] `compose.yaml` / `docker-compose.yml` var, port/label ayarlı
- [ ] Gerekirse Sail script CRLF düzeltildi
- [ ] `sail up -d --build` (veya `docker compose up -d --build`)
- [ ] `sail artisan migrate --force`
- [ ] İsteniyorsa `sail artisan db:seed --force`
- [ ] Tarayıcıdan URL ile kontrol

Bu adımlar tamamlandığında proje ayağa kalkmış olur.
