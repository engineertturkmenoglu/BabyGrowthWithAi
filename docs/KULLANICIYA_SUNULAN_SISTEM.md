# BabyGrowthWithAi — Kullanıcıya Sunulan Sistem (Anlatım Dökümanı)

Bu belge, uygulamanın ebeveyne **ne sunduğunu** işlevsel ve anlaşılır biçimde özetler. Teknik kurulum için `docs/SUNUCU_KURULUM.md`, mimari ve servis detayları için proje kökündeki `SISTEM_DOKUMANI.md` kullanılabilir.

**Son güncelleme:** Nisan 2026

---

## 1. Bu sistem ne işe yarar?

BabyGrowthWithAi, **0–24 ay** aralığındaki bebekler için ebeveynlerin günlük bakım verilerini **tek yerde toplamasına**, bu veriler üzerinden **özetler, hatırlatmalar ve yapay zekâ destekli sohbet** almasına yardımcı olmayı hedefleyen bir **web uygulamasıdır**.

Temel fikir: uyku, beslenme, bez, büyüme, sağlık ve diş çıkarma gibi bilgileri ayrı ayrı not etmek yerine **birbiriyle ilişkili** şekilde kaydetmek; böylece hem siz hem de sistem “bugün ne oldu?” sorusuna daha net cevap verebilir.

> **Önemli:** Uygulama **tıbbi cihaz veya teşhis aracı değildir**. Acil durumlarda her zaman bir sağlık kuruluşuna başvurun. AI yanıtları genel bilgilendirme amaçlıdır.

---

## 2. Kimler için?

- Bebeğinin **günlük rutinini** (uyku, emzirme/biberon, bez, vb.) düzenli takip etmek isteyen ebeveynler.
- **Aşı takvimi**, büyüme ölçümleri veya ek gıda sürecini kaçırmak istemeyen kullanıcılar.
- Verilerine dayalı **özet ve öneri** görmek isteyen; gerektiğinde **AI ile soru-cevap** yapmak isteyen kullanıcılar.

---

## 3. Hesap ve güvenlik

- **Kayıt / giriş** (Laravel Breeze ile e-posta ve şifre).
- **E-posta doğrulaması** (`verified`): bazı sayfalar doğrulanmış hesap ister.
- **Profil:** isim, e-posta, şifre güncelleme; dil ve saat dilimi tercihleri (`users` tablosu ile uyumlu alanlar).

---

## 4. Bebek yönetimi

- Birden fazla bebek eklenebilir; arayüzde **bebek seçici** ile aktif bebek değiştirilir.
- Kayıtlar (uyku, beslenme, vb.) seçili bebeğe bağlanır.

---

## 5. Veri toplama modülleri (kullanıcı ne kaydeder, ne görür?)

### 5.1 Günlük (Dashboard)

- Giriş sonrası ana özet ekranı: hoş geldiniz, hızlı erişimler, istatistik özetleri (uygulama sürümüne göre kartlar ve canlı veri bağlantıları değişebilir).
- **Bildirim zilinde** okunmamış bildirim sayısı (kırmızı rozet) gösterilebilir.

### 5.2 Uyku takibi

- Uyku başlangıç/bitiş, süre, gündüz/gece ayrımı, kalite notu, notlar.
- Günlük toplamlar, son kayıtlar, yaşa uygun uyarı/özetler (sayfa ve Livewire bileşenleri üzerinden).

### 5.3 Beslenme takibi

- Anne sütü (sol/sağ), biberon, ek gıda; zaman, süre, miktar (ml), gıda adı, notlar.
- Canlı süre takibi (zamanlayıcı) desteği.
- Günlük özetler ve geçmiş kayıtlar.

### 5.4 Bez takibi

- Bez değişim zamanı, tip (ıslak/kirli/karma), renk, notlar.
- Günlük sayılar ve hidrasyon ile ilgili özetler.

### 5.5 Büyüme takibi

- Kilo, boy, baş çevresi, ölçüm tarihi.
- WHO persentil grafikleri ve trend ifadeleri (uygulama içi grafik bileşenleri).

### 5.6 Sağlık kayıtları

- Aşı, doktor ziyareti, ilaç, ateş, hastalık gibi kayıt türleri.
- **Aşı takvimi:** yapılandırmaya bağlı olarak resmi takvime uygun hatırlatma mantığı.

### 5.7 Diş çıkarma takibi

- Diş pozisyonu, adı, fark edilme tarihi vb.
- Beklenen / çıkan dişlere göre görsel veya liste takibi.

### 5.8 Beyaz gürültü, uyku rehberi, günlük plan, gelişim

- Route’lar üzerinden erişilen içerik sayfaları: rahatlatıcı sesler, rehber metinleri, plan ve gelişim zaman çizelgesi (içerik `resources/views/pages/` altında).

### 5.9 Analitik ve AI içgörüleri

- **Analytics:** veri özetleri ve grafikler.
- **Insights (AI Insights):** sohbet ve kayıtlardan türetilen özetler, etiketler (backend servisleri `SISTEM_DOKUMANI.md` içinde açıklanmıştır).

### 5.10 AI Koç

- Metin tabanlı sohbet: bebek bağlamı (yaş, son kayıtlar, özetler) modele iletilerek **kişiselleştirilmiş yanıtlar** hedeflenir.
- Günlük mesaj limiti gibi kurallar uygulanabilir (iş kuralları kod ve yapılandırmaya bağlıdır).

---

## 6. Bildirim merkezi ve “akıllı” hatırlatmalar

Bu bölüm, uygulama içi **Bildirimler** ekranı ve veritabanı bildirimlerinin kullanıcıya yansıması için özetlenmiştir.

### 6.1 Ne tür bildirimler var?

E-posta veya telefon **push** bildirimi değil; **uygulama içi bildirim listesi** (`notifications` tablosu). Örnek konular:

- Aşı yaklaşan / gecikmiş
- Beslenme aralığı uzadığında (yaşa göre saat eşiği; gündüz saatleri içinde)
- Ek gıda, büyüme ölçümü, doktor kontrolü
- Diş çıkarma ve uyku ile ilgili hatırlatmalar
- Gıda çeşitliliği, bugün uyku kaydı girilmedi vb.

Her bildirim türü, **Bildirim Ayarları** ekranındaki anahtarlarla (ör. beslenme, aşı, sweet spot) açılıp kapatılabilir. Kapalıysa o kategoriye ait yeni kayıt oluşturulmaz (varsayılan: açık).

### 6.2 Bildirim ne zaman oluşur?

- **Oturum açıkken siteyi kullanırken:** Yaklaşık **10 dakikada bir** (aynı oturumda sık tekrar etmemek için) arka planda senkron çalışır; koşullar uygunsa yeni bildirim yazılır.
- **Sunucu zamanlayıcısı (cron):** Tanımlı görev **saatte bir** tüm kullanıcılar için senkron çalıştırabilir (sunucuda `schedule:run` kurulmuş olmalı).

Yani bildirim, **sabit “şu dakikada kontrol”** değil; senkron çalıştığı anda veriler o anki kuralları sağlıyorsa oluşur.

### 6.3 Tekrar ve okunma

- Aynı içerik için kısa sürede sürekli bildirim yağmaması için **tekrar önleme** (benzer kayıt + okunmamış + son günler) uygulanır.
- Kullanıcı bildirimleri **okundu** işaretleyebilir; kenar çubuğu ve günlük zilinde **okunmamış sayısı** kırmızı rozetle gösterilir.

### 6.4 Dashboard’daki akıllı kartlar

Ana sayfada gösterilen **anında hesaplanan** öneri kartları ile veritabanına yazılan bildirimler **aynı mantığa** dayanabilir; biri ekranda anlık özet, diğeri bildirim geçmişi için kayıttır.

---

## 7. Analiz ve skor katmanı (arka planda)

Sistem, birden fazla veri kaynağını birleştiren **çapraz analiz** ve **anomali / uyarı** üretimi içerebilir (ör. uyku–diş, beslenme–bez, gıda sonrası sağlık olayı). Bu çıktılar:

- Dashboard veya analitik ekranlarında özetlenebilir,
- AI Koç sohbetine bağlam olarak verilebilir,
- **Genel sağlık / wellness skoru** gibi bileşik bir sayı üretilebilir.

Detaylı liste `SISTEM_DOKUMANI.md` bölüm 2’de yer alır.

---

## 8. Dil ve bölge

- Uygulama dili ve mesajlar `config` / dil dosyaları ile yönetilir; kullanıcı profilinde **locale** tercihi desteklenir.
- Zaman dilimi: kullanıcı veya uygulama varsayılanına göre tarih/saat ve zamanlayıcı davranışı etkilenir.

---

## 9. Premium ve faturalandırma

Kodda premium kontrolü için yer tutulmuş olabilir; **gerçek ödeme entegrasyonu** proje aşamasına göre değişir. Arayüzde “Premium’a yükselt” gibi bağlantılar görülebilir.

---

## 10. Sistem sınırları (kullanıcı ne beklememeli?)

| Konu | Açıklama |
|------|----------|
| Push / SMS / e-posta | Varsayılan akışta **uygulama içi** bildirim listesi; anlık telefon bildirimi için ayrı entegrasyon gerekir. |
| Kesin teşhis | AI ve uyarılar **bilgilendirme** amaçlıdır; karar için hekime danışılmalıdır. |
| İnternet | Web uygulaması; çevrimdışı tam kullanım backend tasarımına bağlıdır. |

---

## 11. Özet cümle

BabyGrowthWithAi, ebeveyne **günlük bebek bakımını yapılandırılmış şekilde kaydetme**, **hatırlatmalar ve özetlerle desteklenme** ve **AI ile sorularına yanıt arama** imkânı sunar; tüm bunlar hesap güvenliği ve bebek bazlı veri modeli üzerinden yürütülür.

---

*Bu döküman ürün özeti niteliğindedir. Davranışın kaynak kodla birebir doğrulanması için ilgili `app/Services`, `app/Livewire` ve `routes/web.php` dosyalarına bakınız.*
