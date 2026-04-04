# AI Tabanlı Bebek Çocuk Gelişim Koçu - İş Planı

**Proje Adı:** Baby Sleep AI Coach (Micro-SaaS)  
**Versiyon:** 1.0  
**Tarih:** Şubat 2025

---

## 1. YÖNETİCİ ÖZETİ

### 1.1 Fırsat
Ebeveynler bebek uyku düzenleri konusunda sürekli stres yaşıyor. Mevcut uygulamalar çoğunlukla statik içerik ve takip sunuyor. Gece 03:00'te "Bebeğim uyandı, ne yapayım?" sorusuna anında, kişiselleştirilmiş cevap veren bir çözüm piyasada sınırlı.

### 1.2 Çözüm
AI destekli, kişiselleştirilmiş çocuk gelişim koçu. Uyku takibi + Wake Windows algoritması + 7/24 AI sohbet koçu. Freemium model ile aylık abonelik geliri.

### 1.3 Hedef Pazar
- **Birincil:** Türkiye (0-3 yaş bebekli ebeveynler)
- **İkincil:** Global (İngilizce versiyon ile)

### 1.4 Rakip Avantajı
- **Uyudu:** Statik içerik, uzman odaklı
- **Biz:** AI koç, anlık cevap, kişiselleştirme, senaryoya özel tavsiye

### 1.5 Gerekli Yatırım
- Geliştirme: Kendi emeği (sweat equity)
- Hosting: ~$20-50/ay (başlangıç)
- OpenAI API: Kullanıma bağlı (~$50-200/ay başlangıç)
- Domain, araçlar: ~$100/yıl

**Toplam başlangıç maliyeti:** ~$500-1000 (ilk 3-6 ay)

---

## 2. ÜRÜN TANIMI

### 2.1 Ürün Adı (Tasarım Aşamasında)
Örnekler: BabyGrowthWithAi, Bebek Çocuk Gelişim Koçu, SweetDream AI

### 2.2 Temel Özellikler (MVP)

| Özellik | Açıklama | Öncelik |
|---------|----------|---------|
| Kullanıcı kaydı/girişi | Email + şifre, sosyal giriş (opsiyonel) | P0 |
| Bebek profili | İsim, doğum tarihi, birden fazla bebek | P0 |
| Uyku kaydı | Başlangıç, bitiş, tip (gece/gündüz), not | P0 |
| Wake Windows | Yaşa göre uyanıklık penceresi hesaplama | P0 |
| Sweet Spot | Bir sonraki ideal uyutma zamanı tahmini | P0 |
| AI Koç | Sohbet arayüzü, OpenAI API entegrasyonu | P0 |
| Basit grafikler | Günlük/haftalık uyku görselleştirme | P1 |
| White Noise | 2-3 temel ses (yağmur, fan vb.) | P1 |
| Bildirimler | E-posta veya tarayıcı push | P1 |

### 2.3 Premium Özellikler (Monetizasyon)

| Özellik | Ücretsiz | Premium |
|---------|----------|---------|
| Uyku takibi | ✅ Sınırsız | ✅ |
| Wake Windows / Sweet Spot | ✅ | ✅ |
| AI Koç | 3 mesaj/gün | Sınırsız |
| White Noise | 2 ses | Tüm sesler |
| Grafikler | 7 gün | 90 gün, PDF export |
| Sweet Spot bildirimi | ❌ | ✅ |

### 2.4 Teknoloji Stack (MVP)

| Katman | Teknoloji |
|--------|-----------|
| Backend | Laravel 11 |
| Frontend | Blade + Livewire veya Inertia + Vue |
| Veritabanı | MySQL / PostgreSQL |
| AI | OpenAI API (GPT-4 veya GPT-3.5) |
| Hosting | Laravel Forge + DigitalOcean/AWS |
| Ödeme | Stripe (abonelik) |

---

## 3. PAZAR ANALİZİ

### 3.1 Pazar Büyüklüğü

**TAM (Toplam Adreslenebilir Pazar):**
- Türkiye: Yılda ~1.1M doğum → ~2.2M ebeveyn (0-3 yaş)
- Global: Yılda ~140M doğum

**SAM (Hedef Pazar):**
- Türkiye: Uyku sorunu yaşayan / uygulama kullanan ebeveynler: ~%15-20 → ~300-400K aile
- Premium’a ödemeye hazır: ~%5-10 → ~30-50K potansiyel abone

**SOM (Ele Geçirilebilir Pazar - Yıl 1-2):**
- 1.000-5.000 ücretsiz kullanıcı
- 100-500 premium abone
- MRR hedefi: $500-2.500 (Yıl 1 sonu)

### 3.2 Müşteri Personası

**Ana persona: "Stresli Anne"**
- 28-38 yaş, ilk veya ikinci bebek
- Gece uyanmalarından yorgun
- Instagram, anne forumları, Facebook gruplarında aktif
- Uyku danışmanı pahalı buluyor (3000-5000 TL)
- Uygulama kullanmaya açık, abonelik ödemeye hazır (ayda 100-150 TL)

### 3.3 Rakip Analizi

| Rakip | Güçlü Yön | Zayıf Yön | Farkımız |
|-------|-----------|-----------|----------|
| Uyudu | Uzman (Sema Hanım), güven | Statik içerik, senaryoya özel cevap yok | AI koç, anlık kişiselleştirme |
| Huckleberry | Wake windows, grafik | AI yok, pahalı | AI koç, daha uygun fiyat |
| Little Ones | Program satışı | Tek seferlik, esnek değil | Abonelik, sınırsız soru |
| Genel takip uygulamaları | Basit takip | İçerik/koçluk yok | Tam paket: takip + AI koç |

---

## 4. GELİR MODELİ

### 4.1 Freemium

- **Ücretsiz:** Temel takip, sınırlı AI (3 mesaj/gün), 2 white noise
- **Premium:** 4.99$/ay veya 99 TL/ay
  - Sınırsız AI koç
  - Tüm white noise sesleri
  - Gelişmiş grafikler, bildirimler
  - PDF rapor (opsiyonel)

### 4.2 Gelir Projeksiyonu (Türkiye Odaklı)

| Dönem | Ücretsiz Kullanıcı | Premium Dönüşüm (%5) | Abone | Aylık Gelir (TL) |
|-------|---------------------|----------------------|-------|------------------|
| Ay 3 | 500 | 25 | 25 | 2.475 |
| Ay 6 | 2.000 | 100 | 100 | 9.900 |
| Ay 12 | 5.000 | 250 | 250 | 24.750 |
| Ay 24 | 15.000 | 750 | 750 | 74.250 |

*Not: 99 TL/ay abonelik varsayımı*

### 4.3 Alternatif Gelir Kaynakları (İleride)

- Yıllık indirimli plan (99 TL x 10 = 990 TL/yıl)
- Kurumsal lisans (kreş, hastane)
- Affiliate (bebek ürünleri)

---

## 5. GELİŞTİRME YOL HARİTASI

### Faz 1: MVP (8-12 Hafta)

| Hafta | Sprint | Teslimatlar |
|-------|--------|-------------|
| 1-2 | Proje kurulumu, Auth, Bebek CRUD | Kayıt, giriş, bebek ekleme |
| 3-4 | Uyku kaydı, Wake Windows algoritması | Kayıt formu, Sweet Spot hesaplama |
| 5-6 | AI Koç entegrasyonu | OpenAI API, sohbet UI, prompt mühendisliği |
| 7-8 | Grafikler, Dashboard | Chart.js/ApexCharts, günlük/haftalık görünüm |
| 9-10 | White Noise, Bildirimler | 2-3 ses, e-posta/push temel |
| 11-12 | Stripe, Premium mantığı, Test | Abonelik, limitler, beta test |

### Faz 2: Büyüme (Ay 4-6)

- PWA optimizasyonu
- Mobil responsive iyileştirme
- Daha fazla white noise sesi
- İçerik sayfaları (SEO)
- Kullanıcı geri bildirimi iterasyonu

### Faz 3: Ölçekleme (Ay 7-12)

- Flutter mobil uygulama (opsiyonel)
- İngilizce versiyon (global pazar)
- RevenueCat (mobil abonelik)
- Gelişmiş analytics

---

## 6. PAZARLAMA STRATEJİSİ

### 6.1 Başlangıç (Sıfır Bütçe / Düşük Bütçe)

- **Anne grupları:** Facebook, Instagram anne topluluklarında organik paylaşım
- **İçerik pazarlaması:** Blog yazıları (4 ay regresyonu, wake windows nedir vb.) → SEO
- **Referans:** "Arkadaşını davet et, 1 ay premium bedava"
- **Influencer:** Mikro influencer (10-50K takipçi) ile iş birliği

### 6.2 Ücretli (Bütçe Olursa)

- Meta Ads: Anne hedefli reklamlar
- Google Ads: "Bebek uyku" aramaları (CPC yüksek, dikkatli test)
- App Store / Play Store ASO (mobil çıkınca)

### 6.3 Ortaklıklar

- Uyku danışmanları: "Uygulamamızı önerin, komisyon"
- Anne-bebek mağazaları
- Kadın doğum / pediatri kliniği iş birlikleri

---

## 7. RİSK ANALİZİ

| Risk | Olasılık | Etki | Azaltma |
|------|----------|------|---------|
| AI yanlış tavsiye verir | Orta | Yüksek | Sıkı prompt, disclaimer, tehlikeli konularda "doktora gidin" |
| Güven sorunu (uzman yok) | Yüksek | Yüksek | Kaynak gösterimi, danışman partner |
| Rekabet (Uyudu vb.) | Orta | Orta | AI farkı, niş odaklanma |
| OpenAI maliyetleri artar | Orta | Orta | Rate limit, cache, alternatif model |
| Kullanıcı bulamama | Orta | Yüksek | Erken test, organik pazarlama |

---

## 8. BAŞARI KRİTERLERİ

### MVP Başarı Kriterleri (Ay 3)

- [ ] 50+ kayıtlı kullanıcı
- [ ] 10+ premium deneme
- [ ] AI koç memnuniyeti (NPS/anket)
- [ ] Teknik stabilite (uptime %99+)

### Yıl 1 Hedefleri

- [ ] 5.000 ücretsiz kullanıcı
- [ ] 250 premium abone
- [ ] ~25.000 TL/ay MRR
- [ ] Pozitif kullanıcı geri bildirimi

---

## 9. KAYNAKLAR VE EKİP

### Gerekli Roller (Başlangıç)

| Rol | Sorumluluk | Mevcut |
|-----|------------|--------|
| Geliştirici (Full-Stack) | Laravel, Frontend | ✅ Sen |
| Ürün / İçerik | AI prompt, uyku literatürü | Sen + araştırma |
| Pazarlama | Organik, topluluk | Sen |

### Araçlar

- **Geliştirme:** Laravel, PHPStorm/VSCode, Git
- **Tasarım:** Figma (ücretsiz), Tailwind UI components
- **Hosting:** Laravel Forge + DigitalOcean (~$12/ay)
- **AI:** OpenAI API
- **Ödeme:** Stripe

---

## 10. SONUÇ VE SONRAKİ ADIMLAR

### Hemen Yapılacaklar

1. **Laravel projesi oluştur** (auth, migration, temel modeller)
2. **Veritabanı şeması** tasarla (users, babies, sleeps, subscriptions)
3. **Wake Windows** referans tablosu ve service hazırla
4. **AI Koç** için temel prompt taslağı yaz
5. **Landing page** veya basit marketing sayfası

### Karar Gerektiren Konular

- Uygulama adı
- İlk hedef pazar: Sadece Türkiye mi?
- Uyku danışmanı partner aramak mı?

---

**Döküman Sahibi:** Proje Ekibi  
**Son Güncelleme:** Şubat 2025
