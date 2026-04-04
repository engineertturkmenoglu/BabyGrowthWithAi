# BabyGrowth AI - Sistem Dokumantasyonu

**Versiyon:** 2.0 - Full Feature  
**Son Guncelleme:** Subat 2026

---

## GENEL BAKIS

BabyGrowth AI, 0-24 ay arasi bebeklerin **uyku, beslenme, bez, buyume, saglik, dis cikarma** verilerini toplayan, bu verileri **capraz analiz** eden, **anomali tespit** eden, **AI destekli kisisel kocluk** sunan ve ebeveynlere **akilli bildirimler** gonderen profesyonel bir cocuk buyutme platformudur.

Sistem, bebegin tum yasam verilerini toplayarak aralarindaki **gorulmeyen baglantilari** ortaya cikarir. Ornegin: "Dis cikarma doneminde uyku %23 bozuldu", "Yumurta verildikten 36 saat sonra ates cikti", "Islak bez sayisi dusuk - hidrasyon riski" gibi analizleri otomatik yapar.

AI Koc, bu verilerin tumune sahiptir ve ebeveynle sohbet ederken bebegin o anki durumunu, gecmisini, trendlerini, anomalilerini, hatta ebeveynin daha once hangi konularda endise duydugununu bilir.

---

## 1. VERI TOPLAMA MODULLERI

### 1.1 Uyku Takibi
- **Kayit Edilen Veriler:** Baslangic zamani, bitis zamani, sure, uyku tipi (gece/gunduz), kalite puani (1-5 yildiz), notlar
- **Otomatik Hesaplama:** Sure otomatik hesaplanir, anlik uyku zamanlayicisi vardir
- **Kapsamlar:** "Bugun", "Gunduz uykusu", "Gece uykusu", "Tamamlanan" filtreleri
- **Kullaniciya Sunulan:**
  - Bugunun toplam uyku suresi
  - Gunduz uykusu sayisi
  - Uyaniklik penceresi (yasa gore onerilen)
  - Sweet Spot (ideal sonraki uyutma zamani)
  - Son 5 uyku kaydinin listesi

### 1.2 Beslenme Takibi
- **Kayit Edilen Veriler:** Beslenme tipi (sol meme/sag meme/biberon/ek gida), baslangic zamani, sure, miktar (ml), gida adi, notlar
- **Ozellikler:** Canli zamanlayici ile emzirme suresi takibi
- **Kullaniciya Sunulan:**
  - Bugunun toplam beslenme sayisi (tur bazli: anne sutu, biberon, ek gida)
  - Son beslenme zamani ve gecen s ure
  - Ortalama emzirme suresi
  - Toplam alinan sivi miktari (ml)
  - Denenen tum gida listesi

### 1.3 Bez Takibi
- **Kayit Edilen Veriler:** Degisim zamani, tip (islak/kirli/ikisi/kuru), renk (sari, yesil, kahverengi, siyah, turuncu, kirmizi, beyaz), notlar
- **Kullaniciya Sunulan:**
  - Bugunun toplam degisim sayisi
  - Islak ve kirli dagilimi
  - Hidrasyon gostergesi (islak bez yeterliligi)
  - Renk tabanli saglik uyarilari

### 1.4 Buyume Takibi
- **Kayit Edilen Veriler:** Olcum tarihi, kilo (kg), boy (cm), bas cevresi (cm), notlar
- **Kullaniciya Sunulan:**
  - Son olcum degerleri
  - WHO buyume standartlarina gore persentil grafikleri
  - Olcumler arasi degisim (kilo artisi, boy artisi)
  - 6 aylik buyume tahmini (lineer regresyon + WHO referansi)
  - Kilo durgunlugu veya kaybi uyarisi

### 1.5 Saglik Kayitlari
- **Kayit Edilen Veriler:** Kayit tipi (asi/doktor ziyareti/ilac/ates/hastalik), baslik, aciklama, tarih, deger (orn: 38.5), birim (orn: °C), sonraki tarih, notlar
- **Kullaniciya Sunulan:**
  - Asi takvimi (Turkiye resmi takvimine gore, tamamlanan/beklenen/gecikmis durumu)
  - Doktor ziyaret gecmisi
  - Kullanilan ilaclar listesi
  - Ates takibi (yuksek ates uyarisi)
  - Hastalik gecmisi

### 1.6 Dis Cikarma Takvimi
- **Kayit Edilen Veriler:** Disin pozisyonu, adi, fark edilme tarihi, cikma tarihi, notlar
- **Referans Verisi:** 20 bebek disinin tumu, her birinin beklenen ay araligi
- **Kullaniciya Sunulan:**
  - 20 disin gorsel takvimi (cikti / bekleniyor / gecikti / henuz degil)
  - Ilerleme cubugu (X/20 dis)
  - Beklenen ama henuz cikmamis disler
  - Gecikmis dis uyarisi

### 1.7 AI Koc Sohbetleri
- **Kayit Edilen Veriler:** Sohbet basligi, kullanici mesajlari, AI yanitlari, kullanilan token sayisi
- **AI Insight Cikarimi:** Her sohbet sonrasi otomatik olarak:
  - Soru kategorisi (uyku/beslenme/saglik/gelisim/davranis/genel)
  - Soru ozeti
  - AI onerisi ozeti
  - Endise seviyesi (1-5)
  - Etiketler
- **Kullaniciya Sunulan:**
  - Sohbet gecmisi
  - Kalan gunluk mesaj hakki
  - AI Koc Analizi sayfasi (en cok sorulan konular, endise dagilimi, zaman trendi)

---

## 2. ANALIZ VE ZEKA KATMANI

### 2.1 Capraz Veri Analiz Motoru (CrossDataAnalysisService)

Sistem, farkli veri kaynaklarini birlestirerek **10 farkli capraz analiz** yapar:

#### a) Dis-Uyku Korelasyonu
Dis cikarma doneminde uyku suresinin ne kadar azaldigini hesaplar. Normal donem ortalamasini dis cikarma penceresiyle (3 gun once - 7 gun sonra) karsilastirir.
> *Ornek cikti: "Dis cikarma doneminde uyku %23 azaldi. Bu normal bir durumdur."*

#### b) Beslenme-Bez Hidrasyon Analizi
Gunluk islak bez sayisini beslenme sikligi ile karsilastirir. 6'dan az islak bez = hidrasyon uyarisi.
> *Ornek cikti: "Gunluk ortalama 4 islak bez - beklenenin altinda! Sivi alimini artirin."*

#### c) Gida-Saglik Alerji Tespiti
Verilen her yeni gidadan sonraki 48 saat icinde saglik sorunu (ates, hastalik) olup olmadigini tarar. Suphelileri listeler.
> *Ornek cikti: "Yumurta verildikten sonra saglik sorunu tespit edildi (05.02 - Ates 38.2°C)"*

#### d) Uyku Kalitesi Analizi
Uyku kalitesi puanlarinin ortalamasini, gece/gunduz dagilimini, trend yonunu (iyilesiyor/kotuluyor/stabil) ve dusuk kalite gunlerindeki saglik olaylarini analiz eder.
> *Ornek cikti: "Uyku kalitesi ortalama (3.2/5). Trend: Kotulessiyor. Dusuk kalite gunlerinde: Dis cikarma"*

#### e) Bez Rengi Saglik Analizi
Bez renklerinin dagiliminii inceler ve anormal renklerde (siyah, kirmizi, beyaz) acil saglik uyarisi verir.
> *Ornek cikti: "Kirmizi/kanli dis tespit edildi - hemen doktora basvurun."*

#### f) Buyume-Beslenme Korelasyonu
Iki olcum arasi donemde ortalama gunluk beslenme sayisi ile kilo degisimini karsilastirir.
> *Ornek cikti: "30 gunde 0.8kg kilo aldi (gunluk ort. 7.2 beslenme)."*

#### g) Hastalik-Uyku Etkisi
Hasta gunlerdeki ortalama uykuyu saglikli gunlerle karsilastirir.
> *Ornek cikti: "Hasta gunlerde uyku gunluk ort. 10.2 saat (normal: 13.5 saat)."*

#### h) Gunluk Ritim Analizi
En verimli sekerleme saatini, en sik yatma saatini ve peak beslenme saatini tespit eder.
> *Ornek cikti: "En verimli sekerleme saati: 13:00, yatma saati: 20:00."*

#### i) Emzirme Suresi Trendi
Emzirme surelerinin artiyor mu azaliyor mu oldugunu tespit eder.
> *Ornek cikti: "Ortalama emzirme suresi: 18 dk. Sure azaliyor, bebek daha verimli emiyor olabilir."*

#### j) Genel Saglik Skoru (Wellness Score)
6 kategoriyi agirlikli ortalamayla birlestirerek 0-100 arasi genel bir skor uretir:
- Uyku (%25 agirlik)
- Beslenme (%20 agirlik)
- Hidrasyon (%15 agirlik)
- Buyume (%10 agirlik)
- Saglik (%15 agirlik)
- Asilar (%15 agirlik)

> *Ornek cikti: "Genel: %78 | Uyku: %85, Beslenme: %72, Hidrasyon: %90, Buyume: %100, Saglik: %60, Asilar: %67"*

---

### 2.2 Anomali Tespit Sistemi (AnomalyDetectionService)

Sistem, **9 farkli anomali kategorisinde** otomatik uyari uretir:

| # | Anomali | Ornek Uyari |
|---|---------|-------------|
| 1 | Dusuk uyku | "Bugun uyku suresi ortalamanin %40 altinda." |
| 2 | Sik gece uyanmasi | "Son 3 gecede ortalama 5 parcali uyku tespit edildi." |
| 3 | Dusuk beslenme | "Bugun beslenme sayisi (3) ortalamanin (8) cok altinda." |
| 4 | Uzun beslenme arasi | "Son beslenmenin uzerinden 6 saat gecti." |
| 5 | Dusuk bez / Hidrasyon | "8 saattir islak bez kaydedilmedi." |
| 6 | Yuksek ates | "Son olcum: 39.2°C - Hemen doktora basvurun." |
| 7 | Gecikmis asi | "3 asi zamani gecmis durumda." |
| 8 | Kilo durgunlugu | "30 gunde kilo artisi yok (4.2kg -> 4.2kg)." |
| 9 | Dis cikarma anomalileri | "3 dis beklenen donemden sonra hala cikmadi." |
| 10 | Bez rengi kritik | "Siyah renkli dis tespit edildi - doktora danisin." |
| 11 | Uyku kalitesi dususu | "Uyku kalitesi gecen haftaya gore %30 dustu." |
| 12 | Gida alerjisi olasiligi | "Yumurta verildikten sonra 48 saat icinde ates cikti." |

Her uyari 3 seviyeli: Bilgi (mavi), Uyari (sari), Kritik (kirmizi).

---

### 2.3 AI Koc - Tam Baglamli Zeka

AI Koc, sohbet sirasinda bebegin **tum verilere** erisir. Gonderilen baglam:

```
=== BABY PROFILE ===
Isim, yas (ay/hafta/gun), dogum tarihi, cinsiyet

--- RECOMMENDED SCHEDULE ---
Uyaniklik pencereleri, onerilen sekerleme sayisi, gunduz/gece uyku suresi

--- GROWTH DATA ---
Son olcumler + trend (kilo/boy degisimi) + 3 aylik tahmin

--- SLEEP DATA ---
Bugunun uykusu, 7 gunluk ortalama, son 10 kayit (kalite + notlar), uyku kalitesi

--- FEEDING DATA ---
Son 24 saat beslenme detayi, tur dagilimi, toplam ml, ortalama sure,
TUM DENENMIS GIDALAR LISTESI

--- DIAPER DATA ---
Son 24 saat bez detayi, renk dagilimi, notlar, 3 gunluk hidrasyon gostergesi

--- HEALTH DATA ---
Son 10 saglik kaydi, aktif ilaclar

--- VACCINATION STATUS ---
Ilerleme, GECIKMIS asilar, 30 gun icinde yaklasan asilar

--- TEETHING STATUS ---
Cikan disler, beklenen disler, gecikmis disler, son cikan dis tarihi

--- WELLNESS SCORE ---
7 gunluk genel skor (uyku/beslenme/hidrasyon/buyume/saglik/asi)

--- CROSS-DATA ANALYSIS ---
Dis-uyku korelasyonu, hidrasyon durumu, gida alerji uyarilari,
bez rengi uyarilari, uyku kalitesi trendi, gunluk ritim kaliplari

--- PARENT'S RECENT CONCERNS ---
Ebeveynin son 14 gunde en cok endise duydugu 5 konu

--- FREQUENTLY ASKED TOPICS ---
Ebeveynin son 30 gunde en cok sordugu konular (ornek: "Uyku (8x), Beslenme (5x)")

--- ACTIVE ALERTS ---
Aktif anomali uyarilari (kritik ve uyari seviyesi)
```

Bu sayede AI, su tur yanıtlar verebilir:
- "Goruyorum ki gecen hafta dis cikarma doneminde uykunuz %20 azalmis. Bu tamamen normal..."
- "Yumurta verdikten sonra ates ciktigini goruyorum, bu bir alerji belirtisi olabilir..."
- "3 gundur islak bez sayiniz dusuk, bebeginizin sivi alimini artiralim..."
- "Kilo artisi son 1 ayda durmus gorunuyor, beslenme duzeni hakkinda konusalim..."

---

## 3. KULLANICIYA SUNULAN EKRANLAR

### 3.1 Dashboard (Ana Sayfa)
Bebegin tum durumunun tek bakista goruldugu ana ekran:

**Ust Kisim:**
- Bebek karti (isim, yas, dogum tarihi, ay ilerlemesi)
- Hizli bilgi etiketleri (gunluk uyku, uyaniklik penceresi, sekerleme sayisi)

**Genel Saglik Skoru:**
- 0-100 arasi agirlikli wellness skoru cubugu
- 6 kategori mini kartlari (Uyku, Beslenme, Hidrasyon, Buyume, Saglik, Asilar)

**Istatistik Kartlari (1. Satir):**
- Toplam uyku (saat:dakika)
- Gunduz uykusu sayisi (+ onerilen)
- Uyaniklik penceresi (dakika araligi)
- Sweet Spot (sonraki ideal uyutma zamani)

**Istatistik Kartlari (2. Satir):**
- Beslenme (toplam + tur bazli badge'lar + son beslenme zamani)
- Bez (toplam + islak/kirli + hidrasyon durumu)
- Buyume (son kilo + boy + bas cevresi + ne zaman olculdu)
- Disler (X/20 ilerleme cubugu + beklenen dis sayisi)

**Akilli Bildirimler:**
- Aksiyon odakli, tiklanabilir bildirim kartlari (yaklasan asi, beslenme zamani, dis cikarma uyarisi vb.)
- Her bildirim ilgili sayfaya yonlendirir

**Akilli Uyarilar:**
- Anomali tespit sistemi tarafindan uretilen uyarilar (renk kodlu: kritik/uyari/bilgi)

**Haftalik Ozet:**
- AI tarafindan uretilen dogal dilde haftalik analiz
- Uyku, beslenme, bez, genel skor yuzdeleri
- Bu hafta cikan yeni disler

**Capraz Veri Analizi:**
- Dis-Uyku iliskisi
- Hidrasyon durumu
- Uyku kalitesi + trend
- Gida reaksiyonu supheleri
- Gunluk ritim kaliplari
- Bez rengi uyarilari

**Ana Icerik:**
- Bugunun programi (zamanlama ile uyku/uyaniklik planı)
- Gelisim durumu (motor/bilissel/sosyal/dil gelisim hedefleri)
- Beslenme bilgisi (yasa gore oneriler)
- Hizli erisim butonlari (uyku/beslenme/bez/buyume/saglik/AI koc)
- Onerilen aktiviteler
- Uyku bilgi karti
- Dikkat edilmesi gerekenler (uyarilar)
- Doktor kontrolleri ve asilar
- Gunun ipucu

**Son Uyku Kayitlari:**
- Son 5 uyku kaydinin ozet listesi

---

### 3.2 Uyku Takip Sayfasi
- Anlik uyku baslat/durdur butonu
- Manuel kayit formu (tarih, zaman, tur, kalite, not)
- Bugunun ozeti
- Gecmis kayitlar listesi (duzenle/sil)

### 3.3 Beslenme Takip Sayfasi
- Tur secimi (sol meme/sag meme/biberon/ek gida)
- Canli zamanlayici
- Miktar ve gida adi girisi
- Bugunun istatistikleri
- Gecmis kayitlar

### 3.4 Bez Takip Sayfasi
- Hizli kayit butonlari (islak/kirli/ikisi)
- Renk secimi
- Bugunun istatistikleri
- 7 gunluk ortalama

### 3.5 Buyume Takip Sayfasi
- Kilo, boy, bas cevresi giris formu
- WHO persentil grafikleri (Chart.js)
- 6 aylik buyume tahmini
- Olcum gecmisi

### 3.6 Saglik Kayitlari Sayfasi
- Asi takvimi (Turkiye resmi takvimi, durum gostergeli)
- Doktor ziyareti kaydi
- Ilac takibi
- Ates olcum kaydi
- Hastalik kaydi

### 3.7 Dis Cikarma Takvimi
- 20 disin gorsel listesi (ust/alt cene)
- Her dis icin durum: Cikti (yesil), Bekleniyor (sari/animasyonlu), Gecikti (kirmizi), Henuz degil (gri)
- Tikla ile dis cikarma kaydi
- Ilerleme istatistikleri

### 3.8 AI Koc Sohbet
- Gercek zamanli sohbet arayuzu
- Sohbet gecmisi
- Gunluk mesaj limiti gostergesi
- Coklu AI saglayici destegi (Groq/Gemini/OpenAI)

### 3.9 AI Koc Analizi Sayfasi
- Toplam sorulan soru sayisi
- Kategori dagilimi (uyku, beslenme, saglik vb.)
- Endise seviyesi dagilimi
- Populer etiketler
- Yuksek endise konulari listesi
- Filtreleme (kategoriye gore, zaman araligina gore)

### 3.10 Analitik Sayfasi
- Uyku trend grafigi (gunluk bazda)
- Beslenme trend grafigi
- Bez degisim trend grafigi
- Ates takip grafigi
- Haftalik ozet
- Buyume ozet
- AI Koc analizi

### 3.11 Gelisim Takvimi Sayfasi
- Yasa gore gelisim bilgileri
- Motor, bilissel, sosyal, dil gelisimi hedefleri
- Milestonelar (kontrol listesi)

### 3.12 Gunluk Plan Sayfasi
- Saate gore uyku/uyaniklik programi
- Yasa gore ozellestirilmis

### 3.13 Uyku Rehberi Sayfasi
- Uyku egitim yontemleri
- Yasa gore uyku onerileri

### 3.14 Beyaz Gurultu Sayfasi
- Cesitli beyaz gurultu sesleri
- Oynatici kontrolleri
- Premium sesler

### 3.15 Bildirim Ayarlari Sayfasi
- 8 farkli bildirim kategorisi icin acma/kapama:
  - Sweet Spot Hatirlatmalari
  - Asi Hatirlatmalari
  - Beslenme Hatirlatmalari
  - Doktor Randevulari
  - Dis Cikarma Bildirimleri
  - Buyume Olcum Hatirlatma
  - Gida Takip Bildirimleri
  - Genel Bildirimler
- Bildirim gecmisi

---

## 4. AKILLI BILDIRIM SISTEMI

Sistem, 7 farkli kaynagin bildirimlerini otomatik uretir:

### 4.1 Asi Hatirlatmalari
- 30 gun onceden yaklasan asi bildirimi
- 7 gun onceden acil asi hatirlatmasi
- Gecikmis asi uyarisi (60 gune kadar)

### 4.2 Dis Cikarma Bildirimleri
- Beklenen dis cikarma donemi hakkinda bilgilendirme
- Yeni dis ciktiktan sonra uyku etki uyarisi
- Soguk dis kasimalari onerisi

### 4.3 Beslenme Hatirlatmalari
- Yasa gore maksimum beslenme arasi asildignda uyari
- 5-7 ay arasinda ek gida baslama hatirlatmasi

### 4.4 Buyume Olcum Hatirlatmasi
- Ilk olcum girilmediyse hatirlatma
- Periyodik olcum zamani (6 aydan kucuk: aylik, 6 aydan buyuk: 2 ayda bir)

### 4.5 Doktor Ziyaret Hatirlatmasi
- Standart kontrol takvimi: 1, 2, 4, 6, 9, 12, 15, 18, 24. ay
- 14 gun oncesinden hatirlatma

### 4.6 Gida Cesitlilik Bildirimleri
- 5+ gundur ek gida kaydedilmediyse hatirlatma
- 8 aydan buyuk ama 10'dan az gida denenmisse cesitlendirme onerisi

### 4.7 Uyku Kaydi Hatirlatmasi
- Ogle sonrasi henuz kayit girilmediyse hatirlatma

---

## 5. HAFTALIK RAPOR

Her hafta otomatik olarak uretilen kapsamli rapor:

- **Donem bilgisi:** Hafta baslangic/bitis, bebek adi, yas
- **Uyku ozeti:** Toplam saat, onceki haftayla karsilastirma (% degisim), gece/gunduz dagilimi, en iyi/en kotu gun
- **Beslenme ozeti:** Toplam sayi, tur dagilimi, toplam ml, ortalama sure, onceki haftayla karsilastirma
- **Bez ozeti:** Toplam, islak/kirli dagilimi, gunluk ortalama, onceki haftayla karsilastirma
- **Buyume ozeti:** Son olcumler, onceki olcumle kilo/boy degisimi
- **Saglik ozeti:** Asilar, doktor ziyaretleri, ilaclar, en yuksek ates, hastalik sayisi
- **Dis ozeti:** Bu hafta cikan yeni disler, toplam cikan dis
- **AI Endise ozeti:** En cok sorulan konular, yuksek endise konulari
- **Capraz analiz ozeti:** Wellness skoru, hidrasyon durumu, uyku kalitesi trendi, gunluk ritim kaliplari
- **Haftalik skor:** Uyku, beslenme, bez, genel (0-100)
- **AI anlatisi:** Dogal dilde yazilmis haftalik ozet

---

## 6. REFERANS VERILERI

Sistem, su referans veritabanlarini icerir:

- **WHO Buyume Standartlari:** 0-24 ay arasi kilo, boy, bas cevresi persentil verileri
- **Turkiye Asi Takvimi:** Resmi asi programi (isim, ay, yas)
- **Dis Cikarma Takvimi:** 20 bebek disi (isim, pozisyon, ust/alt, beklenen ay araligi, sira)
- **Uyaniklik Pencereleri:** Yasa gore onerilen uyaniklik sureleri, sekerleme sayisi, gunduz/gece uyku sureleri
- **Gelisim Bilgileri:** 0-12 ay arasi ay bazinda motor, bilissel, sosyal, dil gelisimi hedefleri, aktiviteler, uyarilar, ipuclari

---

## 7. TEKNIK ALTYAPI

- **Framework:** Laravel 11 + Livewire (reaktif bilesenler)
- **Veritabani:** MySQL (17 tablo)
- **Frontend:** Blade + Tailwind CSS + Alpine.js
- **Grafikler:** Chart.js
- **AI:** Groq (Llama 3.3 70B, ucretsiz) / Google Gemini / OpenAI (coklu saglayici)
- **Mimari:** Service katmani (10 servis), Livewire bilesenler (18 bilesen), Eloquent ORM (14 model)

---

## 8. KULLANICIYA VERILEN DEGER OZETI

| Alan | Ne Yapiyoruz | Rakiplerden Farki |
|------|-------------|-------------------|
| Uyku | Kayit + Wake Window + Sweet Spot + Kalite + AI analiz | Capraz analiz (dis-uyku, hastalik-uyku) |
| Beslenme | Kayit + Zamanlayici + Gida listesi + Miktar | AI ile gida alerji tespiti, gida cesitlilik takibi |
| Bez | Kayit + Renk + Hidrasyon | Renk tabanli saglik uyarisi, beslenme-bez korelasyonu |
| Buyume | WHO grafikleri + Tahmin | 6 ay buyume tahmini, kilo-beslenme korelasyonu |
| Saglik | Asi + Doktor + Ilac + Ates + Hastalik | Otomatik gecikmis asi uyarisi, gida-saglik baglantisi |
| Disler | 20 dis takvimi + Durum | Dis-uyku etki analizi, aktif dis cikarma uyarisi |
| AI Koc | 7/24 sohbet | TUM verilere erisim, capraz analiz bilgisi, ebeveyn endise gecmisi |
| Bildirimler | 7 kaynak | Proaktif: asi, dis, buyume, gida, doktor, beslenme, uyku |
| Analiz | 10 capraz analiz + 12 anomali + Wellness skoru | Tum verilerin baglantili analizi |
| Rapor | Haftalik otomatik ozet | Onceki haftayla karsilastirma, AI anlatisi, skor |

---

## 9. ORNEK KULLANICI SENARYOLARI

**Senaryo 1: "Bebegim gece cok uyaniyor"**
- Sistem, son 3 gecedeki parcali uyku sayisini tespit eder ve uyari verir
- Dis cikarma donemindeyse, dis-uyku korelasyonunu gosterir
- AI Koc, dis cikarma doneminde uyku duzeninin bozulmasinin normal oldugunu, soguk dis kasimalari onerisini verir
- Haftalik raporda gecen haftayla uyku suresi karsilastirmasi yapilir

**Senaryo 2: "Yeni gida verdim, kotu oldu mu?"**
- Gida alerji tespit motoru, verilen gidadan sonraki 48 saat icindeki saglik olaylarini tarar
- Eslesme bulursa "Suphe" uyarisi verir
- AI Koc, bu gidayi gecici birakmay ve doktora danismayi onerir
- Denenen tum gidalar listesini tutar

**Senaryo 3: "Bebegim yeterli sivi aliyor mu?"**
- Islak bez sayisi + beslenme sikligi = Hidrasyon skoru
- 3 gunluk ortalama islak bez gostergesi
- Bez rengi analizi ile ek saglik bilgisi
- AI Koc, hidrasyon durumunu detayli aciklar

**Senaryo 4: "Asi zamani ne zaman?"**
- Yaklasan asi: 30 gun once bildirim
- Acil asi: 7 gun once vurgulu bildirim
- Gecikmis asi: Kirmizi uyari
- AI Koc, asi takviminden haberdar, asiyla ilgili sorulara cevap verir

---

*Bu dokuman, BabyGrowth AI sisteminin mevcut tum ozelliklerini kapsamli olarak aciklamaktadir.*




BabyGrowth AI, bir bebek hakkında toplanabilecek her veriyi toplayan ve bunları birbirine bağlayarak ebeveynin fark edemeyeceği örüntüleri ortaya çıkaran bir sistemdir. İşte ne yapıyoruz:
Veri Toplama (7 Modül)
Uyku (kalite dahil), beslenme (gıda listesi dahil), bez (renk dahil), büyüme (WHO persentilleri), sağlık (aşı takvimi dahil), diş çıkarma (20 diş takvimi), AI sohbet (endişe analizi)
Zeka Katmanı
10 çapraz analiz: Diş-uyku, beslenme-bez hidrasyon, gıda alerji tespiti, uyku kalitesi trendi, bez rengi sağlık uyarısı, büyüme-beslenme korelasyonu, hastalık-uyku etkisi, günlük ritim, emzirme trendi, genel wellness skoru
12 anomali tespiti: Düşük uyku, sık gece uyanması, düşük beslenme, uzun ara, düşük bez, yüksek ateş, gecikmiş aşı, kilo durgunluğu, diş gecikme, bez rengi kritik, kalite düşüşü, gıda alerjisi
AI Coach: Tüm verilere tam erişimli, ebeveynin endişe geçmişini bilen, anomalilerden haberdar 7/24 kişisel koç
Proaktif Bildirimler (7 Kaynak)
Aşı, diş, beslenme, büyüme ölçüm, doktor kontrol, gıda çeşitlilik, uyku hatırlatmaları
Dashboard
Wellness skoru, 8 istatistik kartı, akıllı bildirimler, anomali uyarıları, haftalık AI özeti, çapraz analiz kartları, günlük program, gelişim durumu