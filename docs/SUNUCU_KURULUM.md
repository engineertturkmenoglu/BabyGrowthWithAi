# BabyGrowthWithAi — Sunucu Kurulum Rehberi (Uçtan Uca)

Bu doküman üç ana parçadan oluşur:

1. **Yerel bilgisayarda** projeyi Git ile düzenleyip **GitHub’a gönderme**
2. **SSH** ile Ubuntu sunucuya bağlanma
3. Sunucuda **Docker** ile uygulamayı ayağa kaldırma (mevcut adımlar)

Başka bir makinede veya yeni sunucuda tekrar kurarken sırayı takip edin.

---

## I. Yerel bilgisayardan GitHub’a aktarma

### I.1 GitHub’da boş repo oluşturma

1. [github.com](https://github.com) → sağ üst **+** → **New repository**
2. **Repository name:** örn. `babygrowthwithai`
3. **Private** veya **Public** seçin
4. “Add a README” işaretlemeyin (yerelde zaten kod varsa çakışma olur)
5. **Create repository** → sayfada görünen URL’leri not edin:
   - HTTPS: `https://github.com/KULLANICI_ADI/babygrowthwithai.git`
   - SSH: `git@github.com:KULLANICI_ADI/babygrowthwithai.git`

`KULLANICI_ADI` sizin GitHub kullanıcı adınız veya organizasyon adıdır.

### I.2 Yerelde Git durumu (proje klasöründe)

Terminalde proje kökünde (`BabyGrowthWithAi`):

```bash
cd /path/to/BabyGrowthWithAi
git status
```

- **Zaten `git` ile takip ediliyorsa:** Uzak repo ekleyip push yeterli (I.4).
- **Henüz repo değilse:** aşağıdaki gibi başlatın (I.3).

### I.3 İlk kez Git başlatma (gerekirse)

```bash
git init
git branch -M main
git add .
git commit -m "Initial commit"
```

`.env` dosyasının **commit edilmediğinden** emin olun (`.gitignore` içinde olmalı). Gizli anahtarlar repoya girmemeli.

### I.4 Uzak repo (origin) ve ilk push

GitHub’da oluşturduğunuz adresi ekleyin:

**HTTPS ile (ilk denemede kolay):**

```bash
git remote add origin https://github.com/KULLANICI_ADI/babygrowthwithai.git
git push -u origin main
```

İstendiğinde: GitHub kullanıcı adı + **Personal Access Token** (Classic veya fine-grained; şifre yerine token kullanılır).

**SSH ile (önerilen, uzun vadede):**

Yerel makinede anahtar yoksa:

```bash
ssh-keygen -t ed25519 -C "github-laptop" -f ~/.ssh/id_ed25519_github -N ""
cat ~/.ssh/id_ed25519_github.pub
```

Çıkan satırı GitHub → **Settings → SSH and GPG keys → New SSH key** ile ekleyin.

`~/.ssh/config` örneği:

```
Host github.com
  HostName github.com
  User git
  IdentityFile ~/.ssh/id_ed25519_github
  IdentitiesOnly yes
```

```bash
chmod 600 ~/.ssh/config ~/.ssh/id_ed25519_github
ssh -T git@github.com
```

Bağlantı OK ise:

```bash
git remote add origin git@github.com:KULLANICI_ADI/babygrowthwithai.git
# veya HTTPS eklediyseniz:
# git remote set-url origin git@github.com:KULLANICI_ADI/babygrowthwithai.git
git push -u origin main
```

### I.5 Sonraki geliştirmeler (günlük akış)

```bash
git add .
git commit -m "Kısa açıklama"
git push origin main
```

---

## II. Sunucuya SSH ile bağlanma

### II.1 Bağlantı bilgileri

- **IP adresi** veya alan adı (örn. `203.0.113.10`)
- **Kullanıcı adı:** çoğu VPS’te ilk giriş `root`; bazı sağlayıcılar `ubuntu`, `debian` vb. verir
- **SSH portu:** varsayılan `22`; değiştiyse `-p PORT` kullanın

### II.2 Şifre ile ilk giriş (örnek)

```bash
ssh root@SUNUCU_IP
```

İlk bağlantıda “authenticity of host” uyarısı çıkarsa sunucu sağlayıcınızın verdiği IP ise `yes` yazın, sonra root şifresini girin.

### II.3 SSH anahtarı ile giriş (önerilen)

Yerel makinede (henüz yoksa):

```bash
ssh-keygen -t ed25519 -C "sunucu" -f ~/.ssh/id_ed25519_vps -N ""
```

Public key’i sunucuya ekleyin.

**Sunucuda** (şifre ile bir kez girdikten sonra):

```bash
mkdir -p ~/.ssh
chmod 700 ~/.ssh
nano ~/.ssh/authorized_keys
```

Yerelde:

```bash
cat ~/.ssh/id_ed25519_vps.pub
```

Çıkan tek satırı `authorized_keys` içine yapıştırın, kaydedin:

```bash
chmod 600 ~/.ssh/authorized_keys
```

Yerel `~/.ssh/config`:

```
Host babygrowth-vps
  HostName SUNUCU_IP
  User root
  IdentityFile ~/.ssh/id_ed25519_vps
```

```bash
chmod 600 ~/.ssh/config
ssh babygrowth-vps
```

### II.4 Bağlantı sorunları

- **Connection refused:** sunucuda `sshd` çalışmıyor veya güvenlik duvarı/port kapalı
- **Permission denied:** yanlış kullanıcı, anahtar eklenmemiş veya `authorized_keys` izinleri hatalı
- Bulut panelinde (Hetzner, DigitalOcean, AWS Security Group) **22/tcp** (veya özel portunuz) dışarıya açık olmalı

Bağlantı başarılı olduktan sonra aşağıdaki **sunucu kurulum** adımlarına geçin.

---

## III. Sunucuda kurulum (Ubuntu + Docker)

### III.1 Ön koşullar

- Ubuntu sunucu (root veya sudo)
- Alan adı şart değil; IP ile de çalışır (örn. `http://SUNUCU_IP`)
- Kod GitHub’da; private ise sunucuda **Deploy key** veya HTTPS + token (aşağıda)

### III.2 Sunucu güncelleme ve temel paketler

```bash
apt update && apt upgrade -y
apt install -y git curl ca-certificates
```

### III.3 Docker Engine + Compose eklentisi

```bash
install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
chmod a+r /etc/apt/keyrings/docker.asc
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo "${VERSION_CODENAME:-$VERSION_ID}") stable" | tee /etc/apt/sources.list.d/docker.list > /dev/null
apt update
apt install -y docker-ce docker-ce-cli containerd.io docker-compose-plugin
```

Kontrol: `docker --version` ve `docker compose version`

### III.4 Proje dizini ve kod (GitHub’dan clone)

```bash
mkdir -p /var/www
cd /var/www
```

#### HTTPS ile clone (private repo)

İlk seferde kullanıcı adı + **Personal Access Token** (şifre yerine) istenir.

```bash
git clone https://github.com/KULLANICI_ADI/babygrowthwithai.git
cd babygrowthwithai
```

#### Her `git pull`’da şifre istemesin (önerilen: Deploy key)

Sunucuda:

```bash
ssh-keygen -t ed25519 -C "deploy" -f ~/.ssh/github_deploy -N ""
cat ~/.ssh/github_deploy.pub
```

GitHub: **Repo → Settings → Deploy keys → Add deploy key** (sadece okuma; write işaretlemeyin).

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

İlk soruda fingerprint için `yes` yazın.

```bash
cd /var/www/babygrowthwithai
git remote set-url origin git@github.com:KULLANICI_ADI/babygrowthwithai.git
```

### III.5 Host Nginx ile çakışmayı önleme

Sunucuda daha önce `apt install nginx` yapıldıysa 80 portunu Docker kullanamaz; varsayılan “Welcome to nginx!” sayfası görünür.

```bash
systemctl stop nginx
systemctl disable nginx
```

### III.6 Ortam dosyası `.env`

```bash
cd /var/www/babygrowthwithai
cp .env.example .env
nano .env
```

| Konu | Ne yapılır |
|------|------------|
| **Uygulama** | `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=http://SUNUCU_IP` veya `https://domain` |
| **Veritabanı (Docker)** | `DB_CONNECTION=mysql`, `DB_HOST=mysql`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` |
| **MySQL root (Compose)** | `DB_ROOT_PASSWORD=...` — `docker-compose.yml` içindeki MySQL servisi bunu kullanır |
| **Docker Compose** | `.env` içinde **boş** `APP_PORT=` **yazmayın** (Nginx portu silinir). Repoda `ports: "80:80"` sabitlenmiştir. |
| **E-posta satırı** | `MAIL_FROM_ADDRESS=noreply@example.com` — fazladan/bozuk tırnak, `\"` kullanmayın |
| **Değişken birleştirme** | `MAIL_FROM_NAME="${APP_NAME}"` gibi satırlar Compose’u bozabilir; düz metin yazın: `MAIL_FROM_NAME=BabyGrowthWithAi` |

**Not:** Uygulama saati `config/app.php` içinde **Europe/Istanbul** olarak tanımlıdır; ayrıca `APP_TIMEZONE` gerekmez.

### III.7 Konteynerleri başlatma

```bash
cd /var/www/babygrowthwithai
docker compose build
docker compose up -d
docker compose ps
```

Beklenen: `nginx` satırında `0.0.0.0:80->80/tcp`, `mysql` healthy, `app` up.

### III.8 PHP bağımlılıkları (container içi)

```bash
docker compose exec app composer install --no-dev --optimize-autoloader
```

### III.9 Uygulama anahtarı

```bash
docker compose exec app php artisan key:generate
```

Yazmazsa:

```bash
docker compose exec -u root app php artisan key:generate
```

`grep ^APP_KEY= .env` ile kontrol.

### III.10 Frontend build (Vite — 500 hatasının sık nedeni)

**Önemli:** `npm run build` komutunu **sunucunun kendi** (host) Node’u ile çalıştırmayın; çoğu VPS’te sistem Node’u eski kalır ve Vite 7 çalışmaz (`SyntaxError: Unexpected token '.'` gibi). Frontend derlemesi için aşağıdaki Docker adımını kullanın (image: `node:22-alpine`).

```bash
docker compose --profile build run --rm node
```

Kontrol:

```bash
docker compose exec app test -f public/build/manifest.json && echo OK
```

### III.11 Veritabanı

```bash
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --force
```

### III.12 Dizin izinleri

```bash
docker compose exec -u root app chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
docker compose exec -u root app chmod -R ug+rwx /var/www/html/storage /var/www/html/bootstrap/cache
```

### III.13 Önbellek (üretim)

```bash
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

`.env` veya kod değişince:

```bash
docker compose exec app php artisan config:clear
```

### III.14 Güvenlik duvarı (UFW)

```bash
ufw allow OpenSSH
ufw allow 80/tcp
ufw allow 443/tcp
ufw enable
ufw status
```

Bulut panelinde (Hetzner, AWS vb.) güvenlik grubunda da 80/443 açık olmalı.

### III.15 Güncelleme akışı (deploy)

Yerelde `git push` yaptıktan sonra sunucuda:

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

### III.16 Demo giriş bilgileri (seeder sonrası)

| E-posta | Şifre |
|---------|--------|
| `ayse@demo.com` | `demo123` |
| `admin@babygrowth.com` | `admin123` |

Canlı ortamda bu hesapları kaldırın veya şifreleri değiştirin.

### III.17 Sorun giderme

#### Varsayılan Nginx sayfası

Host’ta `nginx` servisi çalışıyordur → durdurun (III.5).

#### `docker compose ps` — Nginx PORTS boş

Eski sürümde boş `APP_PORT=` sorun çıkarıyordu; güncel `docker-compose.yml` içinde `80:80` sabittir. `git pull` sonrası `docker compose down && docker compose up -d`.

#### HTTP 500 — `No application encryption key`

`php artisan key:generate` + `php artisan config:clear`

#### HTTP 500 — Vite manifest

`public/build/manifest.json` yok → III.10’u çalıştırın.

#### `npm run build` — `SyntaxError: Unexpected token '.'` (vite.js içinde `?.`)

Host’taki Node sürümü Vite 7 için yetersiz (gerekli: **Node ^20.19 veya ≥22.12**). **Çözüm:** III.10’daki gibi build’i Docker ile yapın:

```bash
cd /var/www/babygrowthwithai
docker compose --profile build run --rm node
```

Alternatif (Docker kullanmıyorsanız): [NodeSource](https://github.com/nodesource/distributions) veya `nvm` ile Node 22 kurup sonra `npm ci && npm run build`.

#### HTTP 500 — genel

```bash
docker compose exec app tail -80 storage/logs/laravel.log
```

#### `git pull` kimlik soruyor

Deploy key + SSH remote (III.4) veya `git config --global credential.helper store` (daha az güvenli).

#### MySQL verisini sıfırlamak (dikkat: tüm DB silinir)

```bash
docker compose down
docker volume rm babygrowthwithai_mysql_data
docker compose up -d
# Sonra migrate + seed tekrar
```

### III.18 Mimari özeti

- **app**: PHP 8.4-FPM (`docker/php/Dockerfile`)
- **nginx**: Statik + PHP isteklerini `app:9000`’e iletir
- **mysql**: MySQL 8.4, veri `mysql_data` volume’unda
- **node** (profil `build`): Tek seferlik `npm ci && npm run build`

Ayrıntılı Docker dosyaları: `docker-compose.yml`, `docker/nginx/default.conf`, `docker/php/Dockerfile`.

---

*Son güncelleme: yerel → GitHub → SSH → Docker akışı ve Ubuntu kurulum adımları bir arada; proje içi yığın: Docker + Nginx + MySQL 8.4.*
