# BabyGrowth AI – Ürün Tanıtım & Özellikler Dokümanı

**0–24 ay bebekler için veri odaklı, AI destekli çocuk büyütme platformu**

---

## Giriş

BabyGrowth AI, bebeğinizin uyku, beslenme, bez değişimi, büyüme, sağlık ve diş çıkarma verilerini tek yerde toplayan, bu verileri birbirine bağlayarak **görmediğiniz örüntüleri** ortaya çıkaran ve size **kişiselleştirilmiş AI koçluk** sunan profesyonel bir platformdur.

Tek bir uygulamada hem pratik kayıt araçları hem de derin analiz alırsınız. Bebeğinizin verilerini girin; sistem sizin için analiz etsin, uyarsın ve 7/24 sorularınızı yanıtlasın.

---

## 1. Veri Toplama Modülleri – Ne Kaydediyorsunuz?

### 1.1 Uyku Takibi

**Kaydedilenler:** Başlangıç/bitiş saati, uyku türü (gece / gündüz şekerlemesi), kalite puanı (1–5 yıldız), notlar.

**Size sunduklarımız:**
- Tek dokunuşla “Uyudu / Uyandı” kaydı
- Bugünkü toplam uyku süresi ve hedefle karşılaştırma
- Gece ve gündüz uyku ayrımı
- Yaşa göre **uyku rehberine uyum yüzdesi** (toplam uyku, gece, gündüz, şekerleme sayısı, uyanıklık penceresi)
- **Sweet Spot** – sonraki ideal uyutma zamanı
- Yaşa göre önerilen uyanıklık pencereleri
- Son uyku kayıtları listesi (düzenleme / silme)

**Senaryo:** Bebek uyurken tek dokunuşla başlatırsınız, uyandığında tek dokunuşla durdurursunuz. Süre otomatik hesaplanır, yatağa ne zaman koymanız gerektiği size gösterilir.

---

### 1.2 Beslenme Takibi

**Kaydedilenler:** Beslenme türü (sol meme / sağ meme / biberon / ek gıda), başlangıç–bitiş, süre, miktar (ml), **gıda adı** (ek gıda için), **notlar**.

**Size sunduklarımız:**
- Canlı zamanlayıcı ile emzirme süresi takibi
- Bugünkü beslenme sayıları (emzirme / biberon / ek gıda ayrı)
- Son beslenme zamanı ve geçen süre
- Toplam alınan sıvı miktarı (ml)
- **Tüm denenen gıdaların listesi** (AI ve analizlerde kullanılır)
- Manuel kayıt formu (geçmiş için)
- Kayıt listesinde **notların görüntülenmesi**

**Senaryo:** Emzirmeyi başlattığınızda sayacı açarsınız, bitince durdurursunuz. Ek gıda için yemek adı, miktar ve not girebilirsiniz. “Elma püresi, 50 ml, iştahla yedi” gibi notlar hem listede görünür hem de AI koç tarafından kullanılır.

---

### 1.3 Bez Takibi

**Kaydedilenler:** Değişim zamanı, tip (ıslak / kirli / ikisi / kuru), **renk** (sarı, yeşil, kahverengi, siyah, turuncu, kırmızı, beyaz), notlar.

**Size sunduklarımız:**
- Hızlı kayıt butonları (ıslak, kirli, ikisi)
- Bugünkü toplam değişim sayısı
- Islak ve kirli dağılımı
- **Hidrasyon göstergesi** (yeterli ıslak bez mi?)
- Renk tabanlı sağlık uyarıları (siyah, kırmızı, beyaz gibi kritik renklerde uyarı)

**Senaryo:** Bez değiştirirken hızlı butonla kaydedersiniz. Sistem renk ve sıklığa göre hidrasyon ve sağlık durumunu takip eder; anormal renklerde sizi uyarır.

---

### 1.4 Büyüme Takibi

**Kaydedilenler:** Ölçüm tarihi, kilo (kg), boy (cm), baş çevresi (cm), notlar.

**Size sunduklarımız:**
- WHO büyüme standartlarına göre **persentil grafikleri**
- Ölçümler arası değişim (kilo ve boy artışı)
- **6 aylık büyüme tahmini** (lineer regresyon + WHO referansı)
- Kilo durgunluğu veya kaybı uyarısı
- Ölçüm geçmişi listesi

**Senaryo:** Aylık ölçümleri girersiniz. Sistem persentil eğrilerini çizer, büyüme trendini ve olası sorunları gösterir.

---

### 1.5 Sağlık Kayıtları

**Kaydedilenler:** Kayıt türü (aşı / doktor ziyareti / ilaç / ateş / hastalık), başlık, açıklama, tarih, değer (°C vb.), sonraki tarih, notlar.

**Size sunduklarımız:**
- **Türkiye resmi aşı takvimi** – tamamlanan / yaklaşan / gecikmiş durumu
- Doktor ziyaret geçmişi
- Kullanılan ilaçlar
- Ateş takibi ve yüksek ateş uyarısı
- Hastalık geçmişi

**Senaryo:** Aşıları, doktor kontrollerini, ateş ve hastalıkları kaydedersiniz. Sistem yaklaşan aşıları hatırlatır, gecikmiş aşıları vurgular.

---

### 1.6 Diş Çıkarma Takvimi

**Kaydedilenler:** Dişin pozisyonu, adı, fark edilme tarihi, tam çıkma tarihi, notlar.

**Size sunduklarımız:**
- 20 bebek dişinin görsel takvimi
- Durumlar: çıktı (yeşil), bekleniyor (sarı), gecikti (kırmızı), henüz değil (gri)
- İlerleme çubuğu (X/20 diş)
- Beklenen ama henüz çıkmamış dişlerin listesi
- Tek tıkla diş çıkarma kaydı

**Senaryo:** Diş çıktığında kaydedersiniz. Sistem hangi dişin ne zaman beklenebileceğini gösterir, gecikmelerde uyarır.

---

### 1.7 AI Koç Sohbetleri

**Kaydedilenler:** Sohbet başlığı, kullanıcı mesajları, AI yanıtları.

**Size sunduklarımız:**
- Gerçek zamanlı sohbet
- Sohbet geçmişi
- Günlük mesaj limiti göstergesi
- **AI Insight çıkarımı** – her sohbetten kategori, soru özeti, AI önerisi, endişe seviyesi ve etiketler otomatik çıkarılır

**Senaryo:** “Bebeğim gece çok uyanıyor” yazarsınız. AI bebeğinizin tüm verilerine (uyku, beslenme, diş, sağlık vb.) bakarak kişiselleştirilmiş cevap verir.

---

## 2. Zeka Katmanı – Verileriniz Nasıl Analiz Ediliyor?

### 2.1 Çapraz Veri Analizleri (10 Analiz)

Sistem, farklı veri kaynaklarını birleştirerek aşağıdaki analizleri yapar:

| Analiz | Açıklama | Örnek Çıktı |
|--------|----------|-------------|
| **Diş–Uyku Korelasyonu** | Diş çıkarma döneminde uyku ne kadar etkileniyor? | "Diş çıkarma döneminde uyku %23 azaldı. Bu normal bir durumdur." |
| **Beslenme–Bez Hidrasyon** | Islak bez sayısı beslenmeye göre yeterli mi? | "Günlük ortalama 4 ıslak bez – beklenenin altında! Sıvı alımını artırın." |
| **Gıda–Sağlık Alerji Tespiti** | Yeni gıdadan sonra 48 saat içinde sağlık sorunu var mı? | "Yumurta verildikten sonra ateş çıktı – alerji şüphesi" |
| **Uyku Kalitesi Analizi** | Uyku kalitesi puanları trendi, gece/gündüz dağılımı | "Ortalama kalite 3.2/5. Trend: Düşüyor." |
| **Bez Rengi Sağlık Analizi** | Anormal bez renkleri (siyah, kırmızı, beyaz) | "Kırmızı/kanlı dışkı tespit edildi – hemen doktora başvurun." |
| **Büyüme–Beslenme Korelasyonu** | Kilo değişimi ile beslenme sıklığı ilişkisi | "30 günde 0.8 kg aldı (günlük ort. 7.2 beslenme)." |
| **Hastalık–Uyku Etkisi** | Hasta günlerde uyku ne kadar etkilendi? | "Hasta günlerde günlük ort. 10.2 saat (normal: 13.5 saat)." |
| **Günlük Ritim Analizi** | En verimli şekerleme saati, yatma saati, beslenme saatleri | "En verimli şekerleme: 13:00, yatma: 20:00." |
| **Emzirme Süresi Trendi** | Emzirme süreleri artıyor mu azalıyor mu? | "Ort. 18 dk. Süre azalıyor – bebek daha verimli emiyor olabilir." |
| **Genel Sağlık Skoru (Wellness)** | 6 kategoride 0–100 arası skor | "Genel: %78 | Uyku: %85, Beslenme: %72, Hidrasyon: %90..." |

---

### 2.2 Anomali Tespit Sistemi (12 Uyarı Türü)

Sistem otomatik olarak şu uyarıları üretir:

- Düşük uyku süresi
- Sık gece uyanması
- Düşük beslenme sayısı
- Uzun beslenme aralığı
- Düşük ıslak bez / hidrasyon riski
- Yüksek ateş
- Gecikmiş aşılar
- Kilo durgunluğu veya kaybı
- Diş çıkarma gecikmesi
- Bez rengi kritik (siyah, kırmızı, beyaz)
- Uyku kalitesi düşüşü
- Gıda alerjisi olasılığı

Her uyarı seviye ile gelir: Bilgi (mavi), Uyarı (sarı), Kritik (kırmızı).

---

### 2.3 AI Koç – Tam Bağlamlı Zeka

AI Koç sohbette bebeğinizin **tüm verilerine** erişir. Bu bağlamın içinde:

- Profil (ad, yaş, doğum tarihi, cinsiyet)
- Önerilen program (uyanıklık pencereleri, şekerleme sayısı)
- Büyüme verileri (son ölçümler, trend, 3 aylık tahmin)
- Uyku verileri (bugün, 7 günlük ortalama, son kayıtlar, kalite)
- Beslenme verileri (son 24 saat detayı, tüm denenen gıdalar listesi)
- Bez verileri (son 24 saat, renk dağılımı, hidrasyon)
- Sağlık kayıtları, aşı durumu, teething durumu
- Wellness skoru ve çapraz analiz sonuçları
- Ebeveynin son endişe konuları
- Sık sorulan konular
- Aktif anomali uyarıları

Bu sayede AI, “Görüyorum ki diş çıkarma döneminde uyku %20 azalmış…” veya “Yumurta verdikten sonra ateş çıkmış, alerji belirtisi olabilir…” gibi bağlama dayalı cevaplar verebilir.

---

## 3. Akıllı Bildirim Sistemi (7 Kaynak)

| Bildirim Türü | Ne Zaman / Ne İçin? |
|---------------|---------------------|
| **Aşı Hatırlatmaları** | 30 gün önceden yaklaşan aşı, 7 gün önceden acil hatırlatma, gecikmiş aşı uyarısı |
| **Diş Çıkarma Bildirimleri** | Beklenen diş dönemi bilgilendirmesi, yeni diş sonrası uyku etki uyarısı |
| **Beslenme Hatırlatmaları** | Uzun beslenme aralığı uyarısı, 5–7 ay arası ek gıda başlama hatırlatması |
| **Büyüme Ölçüm Hatırlatması** | İlk ölçüm girilmediyse hatırlatma, periyodik ölçüm zamanı |
| **Doktor Ziyaret Hatırlatması** | 1, 2, 4, 6, 9, 12, 15, 18, 24. ay kontrolleri, 14 gün önceden |
| **Gıda Çeşitlilik Bildirimleri** | 5+ gündür ek gıda yoksa hatırlatma, 8 ay üstü ve az gıda denendiyse çeşitlendirme önerisi |
| **Uyku Kayıt Hatırlatması** | Öğleden sonra henüz kayıt girilmediyse hatırlatma |

---

## 4. Ekranlar ve Özellikler

### 4.1 Ana Sayfa (Dashboard)

- Bebek kartı: ad, yaş, doğum tarihi, ay ilerlemesi
- **Genel Sağlık Skoru (Wellness)** ve 6 kategori kartı
- İstatistik kartları: uyku, beslenme, bez, büyüme, diş
- **Yaşa göre bugünün uyku hedefi** – ne kadar uyudu, ne kadar kaldı
- Akıllı bildirimler (tıklanabilir, ilgili sayfaya yönlendirir)
- Anomali uyarıları
- Haftalık AI özeti
- Çapraz analiz kartları (diş–uyku, hidrasyon, gıda şüphesi vb.)
- Bugünün programı (zamanlama)
- Gelişim durumu ve önerilen aktiviteler
- Hızlı erişim butonları (uyku, beslenme, bez, büyüme, sağlık, AI koç)
- **Floating Action Button (FAB)** – her sayfada hızlı kayıt (uyku, beslenme, bez)

### 4.2 Uyku Takip Sayfası

- Anlık uyku başlat/durdur
- Manuel kayıt formu
- **Bugünün uyku hedefi kartı** – toplam, gece, gündüz, şekerleme sayısı, kalan süre
- Geçmiş kayıtlar

### 4.3 Uyku Rehberi

- Yaşa göre uyku ihtiyaçları tablosu
- **Kişisel uyum raporu** – yaşa göre rehbere uyum yüzdesi (toplam, gece, gündüz, şekerleme, uyanıklık penceresi)
- Uyku eğitim yöntemleri (Ferber, CIO, Chair, Pick Up/Put Down, Gentle)
- Uyku ortamı ipuçları
- SSS
- Ne zaman doktora gidilmeli?

### 4.4 Beslenme Takip Sayfası

- Hızlı başlat: sol meme, sağ meme, biberon, ek gıda
- Canlı zamanlayıcı
- Manuel kayıt (tür, başlangıç–bitiş, miktar, gıda adı, **not**)
- Bugünün istatistikleri
- Geçmiş kayıtlar (notlar dahil)

### 4.5 Bez Takip Sayfası

- Hızlı kayıt (ıslak, kirli, ikisi)
- Renk seçimi
- Bugünün ve 7 günlük ortalama istatistikleri

### 4.6 Büyüme Takip Sayfası

- Kilo, boy, baş çevresi girişi
- WHO persentil grafikleri
- 6 aylık büyüme tahmini
- Ölçüm geçmişi

### 4.7 Sağlık Kayıtları Sayfası

- Türkiye aşı takvimi (durum göstergeli)
- Doktor ziyareti, ilaç, ateş, hastalık kayıtları

### 4.8 Diş Çıkarma Takvimi

- 20 dişin görsel listesi
- Durumlar: çıktı, bekleniyor, gecikti, henüz değil
- Tek tıkla kayıt

### 4.9 AI Koç Sohbet

- Gerçek zamanlı sohbet
- Sohbet geçmişi
- Günlük mesaj limiti
- Çoklu AI sağlayıcı desteği (Groq, Gemini, OpenAI)

### 4.10 AI Koç Analizi Sayfası

- Toplam soru sayısı
- Kategori dağılımı
- Endişe seviyesi dağılımı
- Popüler etiketler
- Yüksek endişe konuları
- Filtreleme (kategori, zaman aralığı)

### 4.11 Analitik Sayfası

- Uyku, beslenme, bez, ateş trend grafikleri
- Haftalık özet
- Büyüme özeti
- AI Koç analizi

### 4.12 Gelişim Takvimi

- Yaşa göre motor, bilişsel, sosyal, dil gelişimi hedefleri
- Milestone kontrol listesi

### 4.13 Günlük Plan

- Saate göre uyku/uyanıklık programı
- Yaşa özel

### 4.14 Beyaz Gürültü

- Çeşitli beyaz gürültü sesleri
- Oynatıcı kontrolleri

### 4.15 Bildirim Ayarları

- 8 bildirim türü için aç/kapa: Sweet Spot, aşı, beslenme, doktor, diş, büyüme, gıda takip, genel

---

## 5. Haftalık Rapor

Her hafta otomatik üretilen özet:

- Uyku özeti (toplam saat, önceki haftayla karşılaştırma)
- Beslenme özeti (sayı, tür dağılımı, ml, süre)
- Bez özeti
- Büyüme özeti
- Sağlık özeti (aşılar, doktor, ilaç, ateş, hastalık)
- Diş özeti (bu hafta çıkan yeni dişler)
- AI endişe özeti
- Çapraz analiz özeti
- Wellness skorları
- **AI anlatısı** – doğal dilde haftalık özet

---

## 6. Referans Verileri

- **WHO Büyüme Standartları** (0–24 ay)
- **Türkiye Aşı Takvimi** (resmi program)
- **Diş Çıkarma Takvimi** (20 diş, beklenen ay aralıkları)
- **Uyanıklık Pencereleri** (yaşa göre)
- **Gelişim Bilgileri** (0–12 ay, motor, bilişsel, sosyal, dil)

---

## 7. Örnek Kullanıcı Senaryoları

### Senaryo 1: “Bebeğim gece çok uyanıyor”
- Sistem son 3 gecedeki parçalı uyku sayısını tespit eder
- Diş çıkarma dönemindeyse diş–uyku korelasyonunu gösterir
- AI Koç, diş çıkarmanın uykuyu etkilemesinin normal olduğunu ve soğuk diş kaşıyıcı önerisini verir
- Haftalık raporda uyku karşılaştırması yapılır

### Senaryo 2: “Yeni gıda verdim, kötü oldu mu?”
- Gıda alerji motoru, yeni gıdadan sonraki 48 saatteki sağlık olaylarını tarar
- Eşleşme varsa “Şüphe” uyarısı verir
- AI Koç bu gıdayı geçici bırakmayı ve doktora danışmayı önerir

### Senaryo 3: “Bebeğim yeterli sıvı alıyor mu?”
- Islak bez sayısı + beslenme sıklığı = hidrasyon skoru
- 3 günlük ortalama ıslak bez gösterilir
- Bez rengi analizi ek bilgi sağlar
- AI Koç hidrasyon durumunu detaylı açıklar

### Senaryo 4: “Aşı zamanı ne zaman?”
- 30 gün önceden bildirim
- 7 gün önceden vurgulu hatırlatma
- Gecikmiş aşılar kırmızı uyarı
- AI Koç aşı takviminden haberdar

### Senaryo 5: “Bugün ne kadar uyuması gerekiyor?”
- Dashboard ve uyku sayfasında yaşa göre hedef gösterilir
- Toplam, gece, gündüz ve şekerleme sayısı hedefleri
- Kalan süre ve yüzde ilerleme
- Uyku rehberinde kişisel uyum raporu

### Senaryo 6: “Son yediği yemekler neler?”
- AI Koç beslenme verilerine (gıda adları, miktarlar, notlar dahil) erişir
- Son 24 saat detaylı, tüm denenen gıdalar listesi mevcut
- “Bugün ne yedi?” sorusuna veriye dayalı cevap verir

---

## 8. Çoklu Bebek Desteği

- Birden fazla bebek eklenebilir
- Sol üstten bebek seçici ile hızlı geçiş
- Her bebeğin verileri birbirinden bağımsız
- Bebek değişince sayfa otomatik yenilenir

---

## 9. Özet – BabyGrowth AI Ne Sunar?

| Alan | Ne Sunuyoruz |
|------|--------------|
| **Veri toplama** | Uyku, beslenme, bez, büyüme, sağlık, diş, AI sohbet – tümü tek platformda |
| **Analiz** | 10 çapraz analiz, 12 anomali tespiti, Wellness skoru |
| **AI Koç** | Tüm verilere erişen, kişiselleştirilmiş 7/24 koçluk |
| **Bildirimler** | 7 kaynaktan proaktif hatırlatmalar |
| **Raporlar** | Haftalık otomatik özet, AI anlatısı, karşılaştırmalar |
| **Referans** | WHO, Türkiye aşı takvimi, diş takvimi, uyanıklık pencereleri |
| **Kullanım kolaylığı** | Hızlı kayıt butonları, FAB, tek dokunuşla uyku/beslenme |

---

*Bu doküman BabyGrowth AI’ın tüm özelliklerini kapsar ve ürün pazarlamasında paylaşım için hazırlanmıştır.*
