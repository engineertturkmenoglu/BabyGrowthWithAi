# Ubuntu Sunucuda BabyGrowthWithAi Kurulum Rehberi

Bu doküman, projeyi sıfır bir Ubuntu sunucuda Docker ile ayağa kaldırmak için uygulanan adımların özetiidir. Başka bir sunucuda tekrar kurarken sırayı takip edin.

---

## 0. Ön koşullar

- Ubuntu sunucu (root veya sudo)
- Alan adı şart değil; IP ile de çalışır (örn. `http://SUNUCU_IP`)
- GitHub’da proje reposu (private ise sunucuda SSH **Deploy key** veya HTTPS + token gerekir)

---

## 1. Sunucu güncelleme ve temel paketler

```bash
apt update && apt upgrade -y
apt install -y git curl ca-certificates
```

---

## 2. Docker Engine + Compose eklentisi

```bash
install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
chmod a+r /etc/apt/keyrings/docker.asc
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo "${VERSION_CODENAME:-$VERSION_ID}") stable" | tee /etc/apt/sources.list.d/docker.list > /dev/null
apt update
apt install -y docker-ce docker-ce-cli containerd.io docker-compose-plugin
```

Kontrol: `docker --version` ve `docker compose version`

---

## 3. Proje dizini ve kod

```bash
mkdir -p /var/www
cd /var/www
```

### HTTPS ile clone (private repo)

İlk seferde kullanıcı adı + **Personal Access Token** (şifre yerine) istenir.

```bash
git clone https://github.com/KULLANICI/babygrowthwithai.git
cd babygrowthwithai
```

### Her `git pull`’da şifre istemesin (önerilen: Deploy key)

Sunucuda:

```bash
ssh-keygen -t ed25519 -C "deploy" -f ~/.ssh/github_deploy -N ""
cat ~/.ssh/github_deploy.pub
```

GitHub: **Repo → Settings → Deploy keys → Add deploy key** (sadece okuma, write işaretleme).

```bash
nano ~/.ssh/config
```

```
Host github.com
  HostName github.com
  User git
  IdentityFile ~/.ssh/github_deploy
  IdentitiesOnly yes
```

```bash
chmod 600 ~/.ssh/config ~/.ssh/github_deploy
ssh -T git@github.com
```

İlk soruda fingerprint için `yes` yaz (GitHub resmi ED25519 parmak izi dokümantasyonda yayınlanır).

```bash
cd /var/www/babygrowthwithai
git remote set-url origin git@github.com:KULLANICI/babygrowthwithai.git
```

---

## 4. Host Nginx ile çakışmayı önleme

Sunucuda daha önce `apt install nginx` yapıldıysa 80 portunu Docker kullanamaz; varsayılan “Welcome to nginx!” sayfası görünür.

```bash
systemctl stop nginx
systemctl disable nginx
```

---

## 5. Ortam dosyası `.env`

```bash
cd /var/www/babygrowthwithai
cp .env.example .env
nano .env
```

### Zorunlu / dikkat edilecekler

| Konu | Ne yapılır |
|------|------------|
| **Uygulama** | `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=http://SUNUCU_IP` veya `https://domain` |
| **Veritabanı (Docker)** | `DB_CONNECTION=mysql`, `DB_HOST=mysql`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` |
| **MySQL root (Compose)** | `DB_ROOT_PASSWORD=...` — `docker-compose.yml` içindeki MySQL servisi bunu kullanır |
| **Docker Compose** | `.env` içinde **boş** `APP_PORT=` **yazmayın** (Nginx portu silinir). Repoda `ports: "80:80"` sabitlenmiştir. |
| **E-posta satırı** | `MAIL_FROM_ADDRESS=noreply@example.com` — fazladan/bozuk tırnak, `\"` kullanmayın |
| **Değişken birleştirme** | `MAIL_FROM_NAME="${APP_NAME}"` gibi satırlar Compose’u bozabilir; düz metin yazın: `MAIL_FROM_NAME=BabyGrowthWithAi` |

---

## 6. Konteynerleri başlatma

```bash
cd /var/www/babygrowthwithai
docker compose build
docker compose up -d
docker compose ps
```

Beklenen: `nginx` satırında `0.0.0.0:80->80/tcp`, `mysql` healthy, `app` up.

---

## 7. PHP bağımlılıkları (container içi)

```bash
docker compose exec app composer install --no-dev --optimize-autoloader
```

---

## 8. Uygulama anahtarı

```bash
docker compose exec app php artisan key:generate
```

Yazmazsa:

```bash
docker compose exec -u root app php artisan key:generate
```

`grep ^APP_KEY= .env` ile kontrol.

---

## 9. Frontend build (Vite — 500 hatasının sık nedeni)

```bash
docker compose --profile build run --rm node
```

Kontrol:

```bash
docker compose exec app test -f public/build/manifest.json && echo OK
```

---

## 10. Veritabanı

```bash
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --force
```

---

## 11. Dizin izinleri

```bash
docker compose exec -u root app chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
docker compose exec -u root app chmod -R ug+rwx /var/www/html/storage /var/www/html/bootstrap/cache
```

---

## 12. Önbellek (üretim)

```bash
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

`.env` veya kod değişince:

```bash
docker compose exec app php artisan config:clear
```

---

## 13. Güvenlik duvarı (UFW)

```bash
ufw allow OpenSSH
ufw allow 80/tcp
ufw allow 443/tcp
ufw enable
ufw status
```

Bulut panelinde (Hetzner, AWS vb.) güvenlik grubunda da 80/443 açık olmalı.

---

## 14. Güncelleme akışı (deploy)

```bash
cd /var/www/babygrowthwithai
git pull origin main
docker compose build
docker compose up -d
docker compose exec app composer install --no-dev --optimize-autoloader
docker compose --profile build run --rm node
docker compose exec app php artisan migrate --force
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

---

## 15. Demo giriş bilgileri (seeder sonrası)

| E-posta | Şifre |
|---------|--------|
| `ayse@demo.com` | `demo123` |
| `admin@babygrowth.com` | `admin123` |

Canlı ortamda bu hesapları kaldırın veya şifreleri değiştirin.

---

## 16. Sorun giderme

### Varsayılan Nginx sayfası

Host’ta `nginx` servisi çalışıyordur → durdurun (Bölüm 4).

### `docker compose ps` — Nginx PORTS boş

Eski sürümde boş `APP_PORT=` sorun çıkarıyordu; güncel `docker-compose.yml` içinde `80:80` sabittir. `git pull` sonrası `docker compose down && docker compose up -d`.

### HTTP 500 — `No application encryption key`

`php artisan key:generate` + `php artisan config:clear`

### HTTP 500 — Vite manifest

`public/build/manifest.json` yok → Bölüm 9’u çalıştırın.

### HTTP 500 — genel

```bash
docker compose exec app tail -80 storage/logs/laravel.log
```

### `git pull` kimlik soruyor

Deploy key + SSH remote (Bölüm 3) veya `git config --global credential.helper store` (daha az güvenli).

### MySQL verisini sıfırlamak (dikkat: tüm DB silinir)

```bash
docker compose down
docker volume rm babygrowthwithai_mysql_data
docker compose up -d
# Sonra migrate + seed tekrar
```

---

## 17. Mimari özeti

- **app**: PHP 8.4-FPM (`docker/php/Dockerfile`)
- **nginx**: Statik + PHP isteklerini `app:9000`’e iletir
- **mysql**: MySQL 8.4, veri `mysql_data` volume’unda
- **node** (profil `build`): Tek seferlik `npm ci && npm run build`

Ayrıntılı Docker dosyaları: `docker-compose.yml`, `docker/nginx/default.conf`, `docker/php/Dockerfile`.

---

*Son güncelleme: proje içi Docker + Nginx + MySQL 8.4 yığınına göre hazırlanmıştır.*
