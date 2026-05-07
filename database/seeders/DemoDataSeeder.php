<?php

namespace Database\Seeders;

use App\Models\AiConversation;
use App\Models\AiInsight;
use App\Models\AiMessage;
use App\Models\Baby;
use App\Models\DiaperRecord;
use App\Models\FeedingRecord;
use App\Models\GrowthRecord;
use App\Models\HealthRecord;
use App\Models\NotificationSetting;
use App\Models\SleepRecord;
use App\Models\TeethingRecord;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // 1. KULLANICILAR
        // ============================================================

        // Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@babygrowth.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('admin123'),
                'is_admin' => true,
                'locale' => 'tr',
                'timezone' => 'Europe/Istanbul',
                'email_verified_at' => now(),
            ]
        );

        // Normal kullanıcı
        $user = User::updateOrCreate(
            ['email' => 'ayse@demo.com'],
            [
                'name' => 'Ayse Yilmaz',
                'password' => bcrypt('demo123'),
                'locale' => 'tr',
                'timezone' => 'Europe/Istanbul',
                'email_verified_at' => now(),
            ]
        );

        // ============================================================
        // 2. BEBEKLER (2 çocuk)
        // ============================================================

        // Bebek 1: 7 aylık kız - Elif
        $elif = Baby::updateOrCreate(
            ['user_id' => $user->id, 'name' => 'Elif'],
            [
                'birth_date' => Carbon::now()->subMonths(7)->subDays(10),
                'gender' => 'female',
            ]
        );

        // Bebek 2: 2.5 aylık erkek - Yusuf
        $yusuf = Baby::updateOrCreate(
            ['user_id' => $user->id, 'name' => 'Yusuf'],
            [
                'birth_date' => Carbon::now()->subMonths(2)->subDays(15),
                'gender' => 'male',
            ]
        );

        // Notification settings
        $notifTypes = ['sweet_spot', 'vaccination', 'feeding', 'doctor_visit', 'teething', 'growth', 'food_tracking', 'general'];
        foreach ($notifTypes as $type) {
            NotificationSetting::updateOrCreate(
                ['user_id' => $user->id, 'type' => $type],
                ['enabled' => true]
            );
        }

        // ============================================================
        // 3. ELİF (7 aylık kız) - Kapsamlı Veriler
        // ============================================================
        $this->seedElifData($elif, $user);

        // ============================================================
        // 4. YUSUF (2.5 aylık erkek) - Kapsamlı Veriler
        // ============================================================
        $this->seedYusufData($yusuf, $user);

        $this->command->info('Demo data basariyla olusturuldu!');
        $this->command->info('Admin: admin@babygrowth.com / admin123');
        $this->command->info('Kullanici: ayse@demo.com / demo123');
        $this->command->info("Elif ({$elif->age_formatted}) ve Yusuf ({$yusuf->age_formatted}) icin veriler girildi.");
    }

    // ================================================================
    // ELİF: 7 aylık kız bebek
    // ================================================================
    private function seedElifData(Baby $baby, User $user): void
    {
        $birthDate = $baby->birth_date;

        // ---------- BÜYÜME KAYITLARI (doğumdan bugüne aylık) ----------
        $growthData = [
            [0, 3.20, 49.5, 34.0, 'Dogum olcumu'],
            [1, 4.10, 53.0, 36.5, 'Bir aylik kontrol'],
            [2, 5.00, 56.5, 38.5, null],
            [3, 5.80, 59.5, 40.0, 'Doktor kontrolu - her sey normal'],
            [4, 6.40, 62.0, 41.5, null],
            [5, 7.00, 64.0, 42.5, 'Ek gidaya basladi'],
            [6, 7.50, 66.0, 43.5, '6 aylik kontrol'],
            [7, 7.90, 67.5, 44.0, null],
        ];
        foreach ($growthData as [$month, $w, $h, $hc, $note]) {
            GrowthRecord::updateOrCreate(
                ['baby_id' => $baby->id, 'measured_at' => $birthDate->copy()->addMonths($month)->format('Y-m-d')],
                ['weight_kg' => $w, 'height_cm' => $h, 'head_circumference_cm' => $hc, 'notes' => $note]
            );
        }

        // ---------- SAĞLIK KAYITLARI ----------
        $healthData = [
            // Aşılar
            ['vaccination', 'Hepatit B (1. doz)', $birthDate->copy(), 'Dogumda yapildi'],
            ['vaccination', 'Hepatit B (2. doz)', $birthDate->copy()->addMonth(), 'Sorunsuz'],
            ['vaccination', 'BCG (Verem)', $birthDate->copy()->addMonths(2), '2. ayda yapildi'],
            ['vaccination', 'DaBT-IPA-Hib (1. doz)', $birthDate->copy()->addMonths(2), '5\'li karma asi 1. doz'],
            ['vaccination', 'KPA (1. doz)', $birthDate->copy()->addMonths(2), 'Pnomokok 1. doz'],
            ['vaccination', 'DaBT-IPA-Hib (2. doz)', $birthDate->copy()->addMonths(4), '5\'li karma asi 2. doz'],
            ['vaccination', 'KPA (2. doz)', $birthDate->copy()->addMonths(4), 'Pnomokok 2. doz'],
            ['vaccination', 'Hepatit B (3. doz)', $birthDate->copy()->addMonths(6), '6. ay kontrolunde'],
            ['vaccination', 'DaBT-IPA-Hib (3. doz)', $birthDate->copy()->addMonths(6), '5\'li karma asi 3. doz'],
            ['vaccination', 'KPA (3. doz)', $birthDate->copy()->addMonths(6), 'Pnomokok 3. doz'],
            // Doktor ziyaretleri
            ['doctor_visit', '1. ay kontrolu', $birthDate->copy()->addMonth(), 'Boy/kilo normal. Refleks kontrolleri tamam.'],
            ['doctor_visit', '2. ay kontrolu', $birthDate->copy()->addMonths(2), 'Asilar yapildi. Gelisim normal.'],
            ['doctor_visit', '4. ay kontrolu', $birthDate->copy()->addMonths(4), 'Karni ustune donebiliyor. Asilar yapildi.'],
            ['doctor_visit', '6. ay kontrolu', $birthDate->copy()->addMonths(6), 'Ek gidaya gecis konusuldu. Demir takviyesi baslandi.'],
            // Hastalıklar
            ['illness', 'Soguk alginligi', $birthDate->copy()->addMonths(5)->addDays(10), 'Hafif burun akintisi, 3 gun surdu'],
            ['temperature', 'Ates (asi sonrasi)', $birthDate->copy()->addMonths(4)->addDay(), null, 38.2],
            ['temperature', 'Ates (dis cikarma)', $birthDate->copy()->addMonths(6)->addDays(20), null, 37.8],
            ['medication', 'Demir damlasi', $birthDate->copy()->addMonths(6), 'Gunluk 1ml, 6. aydan itibaren'],
        ];
        foreach ($healthData as $h) {
            $data = [
                'baby_id' => $baby->id,
                'type' => $h[0],
                'title' => $h[1],
                'recorded_at' => $h[2],
                'description' => $h[3] ?? null,
                'notes' => $h[3] ?? null,
            ];
            if (isset($h[4])) {
                $data['value'] = $h[4];
                $data['unit'] = '°C';
            }
            HealthRecord::create($data);
        }

        // ---------- DİŞ KAYITLARI ----------
        $teethData = [
            ['lower_central_right', 'Alt Orta Kesici (Sag)', $birthDate->copy()->addMonths(5)->addDays(20), $birthDate->copy()->addMonths(6)->addDays(5)],
            ['lower_central_left', 'Alt Orta Kesici (Sol)', $birthDate->copy()->addMonths(6)->addDays(10), $birthDate->copy()->addMonths(6)->addDays(25)],
        ];
        foreach ($teethData as [$pos, $name, $noticed, $erupted]) {
            TeethingRecord::updateOrCreate(
                ['baby_id' => $baby->id, 'position' => $pos],
                ['tooth_name' => $name, 'noticed_at' => $noticed, 'erupted_at' => $erupted, 'notes' => null]
            );
        }

        // ---------- UYKU KAYITLARI (son 14 gün) ----------
        for ($day = 13; $day >= 0; $day--) {
            $date = Carbon::today()->subDays($day);

            // Gece uykusu: 19:30-20:30 -> 05:00-07:00 arası (arada 1-2 uyanma)
            $bedtime = $date->copy()->subDay()->setTime(rand(19, 20), rand(0, 30));
            // 1 gece uyanması
            $wake1 = $bedtime->copy()->addHours(rand(3, 4));
            SleepRecord::create([
                'baby_id' => $baby->id,
                'started_at' => $bedtime,
                'ended_at' => $wake1,
                'type' => 'night',
                'quality' => rand(3, 5),
                'notes' => $day < 3 ? null : ($day % 3 === 0 ? 'Huzursuz uyudu' : null),
            ]);
            // Tekrar uyuma
            $sleep2Start = $wake1->copy()->addMinutes(rand(10, 30));
            $morningWake = $date->copy()->setTime(rand(6, 7), rand(0, 30));
            if ($morningWake->gt($sleep2Start)) {
                SleepRecord::create([
                    'baby_id' => $baby->id,
                    'started_at' => $sleep2Start,
                    'ended_at' => $morningWake,
                    'type' => 'night',
                    'quality' => rand(3, 5),
                ]);
            }

            // Sabah şekerlemesi: 09:00-10:00 civarı, 45-90 dk
            $nap1Start = $date->copy()->setTime(9, rand(0, 30));
            $nap1End = $nap1Start->copy()->addMinutes(rand(45, 90));
            SleepRecord::create([
                'baby_id' => $baby->id,
                'started_at' => $nap1Start,
                'ended_at' => $nap1End,
                'type' => 'nap',
                'quality' => rand(3, 5),
            ]);

            // Öğleden sonra şekerlemesi: 13:00-14:00 civarı, 60-120 dk
            $nap2Start = $date->copy()->setTime(13, rand(0, 45));
            $nap2End = $nap2Start->copy()->addMinutes(rand(60, 120));
            SleepRecord::create([
                'baby_id' => $baby->id,
                'started_at' => $nap2Start,
                'ended_at' => $nap2End,
                'type' => 'nap',
                'quality' => rand(3, 5),
            ]);

            // Bazen 3. kısa şekerleme (ilk 7 gün)
            if ($day > 7 && rand(0, 1)) {
                $nap3Start = $date->copy()->setTime(16, rand(0, 30));
                $nap3End = $nap3Start->copy()->addMinutes(rand(20, 40));
                SleepRecord::create([
                    'baby_id' => $baby->id,
                    'started_at' => $nap3Start,
                    'ended_at' => $nap3End,
                    'type' => 'nap',
                    'quality' => rand(2, 4),
                    'notes' => 'Kisa sekerleme',
                ]);
            }
        }

        // ---------- BESLENME KAYITLARI (son 14 gün) ----------
        $solidFoods = ['Havuc puresi', 'Patates puresi', 'Elma puresi', 'Armut puresi', 'Kabak puresi', 'Brokoli puresi', 'Muz', 'Pirinc lapasi', 'Yulaf lapasi', 'Tavuk suyu corbasi', 'Yogurt', 'Avokado'];

        for ($day = 13; $day >= 0; $day--) {
            $date = Carbon::today()->subDays($day);

            // Sabah emzirme (06:30-07:30)
            $t = $date->copy()->setTime(rand(6, 7), rand(15, 45));
            FeedingRecord::create([
                'baby_id' => $baby->id, 'type' => rand(0, 1) ? 'breast_left' : 'breast_right',
                'started_at' => $t, 'ended_at' => $t->copy()->addMinutes(rand(12, 20)),
            ]);

            // Kahvaltı - ek gıda (08:30-09:30)
            $t = $date->copy()->setTime(8, rand(30, 59));
            $food = $solidFoods[array_rand($solidFoods)];
            FeedingRecord::create([
                'baby_id' => $baby->id, 'type' => 'solid',
                'started_at' => $t, 'ended_at' => $t->copy()->addMinutes(rand(15, 25)),
                'food_name' => $food, 'amount_ml' => rand(30, 60),
                'notes' => $day < 3 ? 'Istahli yedi' : null,
            ]);

            // Öğle emzirme (11:00-12:00)
            $t = $date->copy()->setTime(11, rand(0, 45));
            FeedingRecord::create([
                'baby_id' => $baby->id, 'type' => rand(0, 1) ? 'breast_left' : 'breast_right',
                'started_at' => $t, 'ended_at' => $t->copy()->addMinutes(rand(10, 18)),
            ]);

            // Öğle ek gıda (12:30-13:30)
            $t = $date->copy()->setTime(12, rand(30, 59));
            $food2 = $solidFoods[array_rand($solidFoods)];
            FeedingRecord::create([
                'baby_id' => $baby->id, 'type' => 'solid',
                'started_at' => $t, 'ended_at' => $t->copy()->addMinutes(rand(15, 25)),
                'food_name' => $food2, 'amount_ml' => rand(40, 80),
            ]);

            // İkindi emzirme (15:00-16:00)
            $t = $date->copy()->setTime(15, rand(0, 45));
            FeedingRecord::create([
                'baby_id' => $baby->id, 'type' => rand(0, 1) ? 'breast_left' : 'breast_right',
                'started_at' => $t, 'ended_at' => $t->copy()->addMinutes(rand(10, 15)),
            ]);

            // Akşam ek gıda (17:30-18:30)
            $t = $date->copy()->setTime(17, rand(30, 59));
            FeedingRecord::create([
                'baby_id' => $baby->id, 'type' => 'solid',
                'started_at' => $t, 'ended_at' => $t->copy()->addMinutes(rand(15, 25)),
                'food_name' => $solidFoods[array_rand($solidFoods)], 'amount_ml' => rand(30, 60),
            ]);

            // Gece emzirme (19:00-20:00)
            $t = $date->copy()->setTime(19, rand(0, 30));
            FeedingRecord::create([
                'baby_id' => $baby->id, 'type' => 'breast_right',
                'started_at' => $t, 'ended_at' => $t->copy()->addMinutes(rand(12, 20)),
                'notes' => 'Yatmadan once',
            ]);

            // Gece beslenmesi (bazen, 02:00-04:00)
            if (rand(0, 2) > 0) {
                $t = $date->copy()->setTime(rand(2, 3), rand(0, 45));
                FeedingRecord::create([
                    'baby_id' => $baby->id, 'type' => 'breast_left',
                    'started_at' => $t, 'ended_at' => $t->copy()->addMinutes(rand(8, 15)),
                    'notes' => 'Gece beslenmesi',
                ]);
            }
        }

        // ---------- BEZ KAYITLARI (son 14 gün) ----------
        $colors = ['yellow', 'yellow', 'yellow', 'brown', 'brown', 'green'];
        for ($day = 13; $day >= 0; $day--) {
            $date = Carbon::today()->subDays($day);

            // Günde 5-7 bez değişimi
            $changes = rand(5, 7);
            $hours = [7, 9, 11, 13, 15, 17, 19];
            shuffle($hours);
            for ($i = 0; $i < $changes; $i++) {
                $h = $hours[$i] ?? rand(7, 20);
                $type = $i < 3 ? 'wet' : ($i < 5 ? 'both' : 'dirty');
                DiaperRecord::create([
                    'baby_id' => $baby->id,
                    'changed_at' => $date->copy()->setTime($h, rand(0, 55)),
                    'type' => $type,
                    'color' => ($type !== 'wet') ? $colors[array_rand($colors)] : null,
                    'notes' => ($day === 2 && $i === 3) ? 'Biraz yesil, ek gidadan olabilir' : null,
                ]);
            }
        }

        // ---------- AI SOHBET ----------
        $this->seedAiConversations($baby, $user, [
            ['Elif gece 2-3 kez uyaniyor, normal mi?', 'Elif 7 aylik ve gece 2-3 kez uyanmasi bu yasta oldukca yaygin. 6-9 ay arasi uyku regresyonu ve dis cikarma donemi oldugu icin bu beklenen bir durum. Birkaç oneri: 1) Yatma rutinini guclendirir. 2) Gece beslenmeyi kademeli azaltın. 3) Uyku iliskilendirmesini kirmaya calisin.', 'sleep', 'night_waking', 3],
            ['Ek gidaya ne zaman baslamaliyiz?', 'Elif 6 ayini doldurdugu icin ek gidaya baslayabilirsiniz! Zaten baslamissiniz da. Tek tek besin tanitimi yapin, her yeni gidayi 3-5 gun tek verin. Alerjik reaksiyon kontrolu icin onemli.', 'feeding', 'solid_introduction', 1],
            ['Alt disleri cikti ama cok huzursuz', 'Elif\'in alt orta kesici disleri cikti, tebrikler! Dis cikarma doneminde huzursuzluk, salya artisi ve uyku bozulmasi cok normal. Soguk dis kasiyici, disetlerine hafif masaj ve gerekirse doktorunuzla konusarak uygun agri kesici kullanabilirsiniz.', 'health', 'teething', 2],
            ['Elif yeterince kilo aliyor mu?', 'Elif\'in buyume egrisine baktigimda gayet iyi gidiyor. 7 aylik icin 7.9 kg ideal aralikta. Dogum agirliginin 2 katindan fazlasina ulasmas gerekir (3.2 * 2 = 6.4 kg), Elif bunu coktan gecti. Endiseye gerek yok!', 'growth', 'weight_gain', 1],
        ]);

        // ---------- AI INSIGHTS ----------
        AiInsight::create([
            'baby_id' => $baby->id, 'user_id' => $user->id,
            'category' => 'sleep', 'subcategory' => 'night_waking',
            'question_summary' => 'Gece uyanma sikayeti',
            'ai_recommendation' => 'Uyku rutinini guclendirin, gece beslenmeyi kademeli azaltin',
            'tags' => ['uyku', 'gece_uyanmasi', '7_ay'],
            'concern_level' => 3,
        ]);
        AiInsight::create([
            'baby_id' => $baby->id, 'user_id' => $user->id,
            'category' => 'feeding', 'subcategory' => 'solid_introduction',
            'question_summary' => 'Ek gida baslangici',
            'ai_recommendation' => 'Tek tek besin tanitimi, 3-5 gun arayla yeni gida',
            'tags' => ['beslenme', 'ek_gida', 'alerji'],
            'concern_level' => 1,
        ]);
        AiInsight::create([
            'baby_id' => $baby->id, 'user_id' => $user->id,
            'category' => 'health', 'subcategory' => 'teething',
            'question_summary' => 'Dis cikarma huzursuzlugu',
            'ai_recommendation' => 'Soguk dis kasiyici, diset masaji, gerekirse agri kesici',
            'tags' => ['dis', 'huzursuzluk', 'uyku_bozulmasi'],
            'concern_level' => 2,
        ]);
    }

    // ================================================================
    // YUSUF: 2.5 aylık erkek bebek
    // ================================================================
    private function seedYusufData(Baby $baby, User $user): void
    {
        $birthDate = $baby->birth_date;

        // ---------- BÜYÜME KAYITLARI ----------
        $growthData = [
            [0, 3.50, 51.0, 35.0, 'Dogum olcumu - saglikli'],
            [1, 4.50, 55.0, 37.5, '1 aylik kontrol'],
            [2, 5.40, 58.5, 39.0, '2 aylik kontrol - buyume iyi'],
        ];
        foreach ($growthData as [$month, $w, $h, $hc, $note]) {
            GrowthRecord::updateOrCreate(
                ['baby_id' => $baby->id, 'measured_at' => $birthDate->copy()->addMonths($month)->format('Y-m-d')],
                ['weight_kg' => $w, 'height_cm' => $h, 'head_circumference_cm' => $hc, 'notes' => $note]
            );
        }

        // ---------- SAĞLIK KAYITLARI ----------
        $healthData = [
            ['vaccination', 'Hepatit B (1. doz)', $birthDate->copy(), 'Dogumda yapildi'],
            ['vaccination', 'Hepatit B (2. doz)', $birthDate->copy()->addMonth(), '1. ayda yapildi'],
            ['vaccination', 'BCG (Verem)', $birthDate->copy()->addMonths(2), '2. ayda yapildi'],
            ['vaccination', 'DaBT-IPA-Hib (1. doz)', $birthDate->copy()->addMonths(2), '5\'li karma asi'],
            ['vaccination', 'KPA (1. doz)', $birthDate->copy()->addMonths(2), 'Pnomokok 1. doz'],
            ['doctor_visit', 'Dogum sonrasi kontrol', $birthDate->copy()->addDays(3), 'Sarilik kontrolu - normal'],
            ['doctor_visit', '1. ay kontrolu', $birthDate->copy()->addMonth(), 'Refleksler normal, goz temasi kuruyor'],
            ['doctor_visit', '2. ay kontrolu', $birthDate->copy()->addMonths(2), 'Sosyal gulumseme basladi, asilar yapildi'],
            ['temperature', 'Ates (asi sonrasi)', $birthDate->copy()->addMonths(2)->addDay(), null, 37.9],
        ];
        foreach ($healthData as $h) {
            $data = [
                'baby_id' => $baby->id,
                'type' => $h[0],
                'title' => $h[1],
                'recorded_at' => $h[2],
                'description' => $h[3] ?? null,
                'notes' => $h[3] ?? null,
            ];
            if (isset($h[4])) {
                $data['value'] = $h[4];
                $data['unit'] = '°C';
            }
            HealthRecord::create($data);
        }

        // ---------- UYKU KAYITLARI (son 14 gün) ----------
        // Yenidoğan/2 aylık: cok sık uyuma, kısa-orta süreler, gece 2-4 saat bloklar
        for ($day = 13; $day >= 0; $day--) {
            $date = Carbon::today()->subDays($day);

            // Gece uykusu parça parça: 20:00-07:00 arası 3-4 blok
            $nightStart = $date->copy()->subDay()->setTime(20, rand(0, 30));
            $blocks = rand(3, 4);
            $current = $nightStart->copy();
            for ($b = 0; $b < $blocks; $b++) {
                $sleepDuration = rand(120, 210); // 2-3.5 saat bloklar
                $end = $current->copy()->addMinutes($sleepDuration);
                if ($end->hour >= 7 && $end->day === $date->day) {
                    $end = $date->copy()->setTime(rand(6, 7), rand(15, 45));
                }
                SleepRecord::create([
                    'baby_id' => $baby->id,
                    'started_at' => $current,
                    'ended_at' => $end,
                    'type' => 'night',
                    'quality' => rand(2, 4),
                    'notes' => $b > 0 ? 'Emzirme sonrasi tekrar uyudu' : null,
                ]);
                // Arada 20-40 dk beslenme/uyanıklık
                $current = $end->copy()->addMinutes(rand(20, 40));
                if ($current->hour >= 7) {
                    break;
                }
            }

            // Gündüz 4-5 şekerleme (45-60 dk uyanıklık aralarla)
            $napTimes = [
                [8, rand(30, 59), rand(30, 60)],
                [10, rand(30, 59), rand(30, 50)],
                [12, rand(30, 59), rand(30, 60)],
                [15, rand(0, 30), rand(30, 50)],
                [17, rand(0, 30), rand(20, 40)],
            ];
            $napCount = rand(4, 5);
            for ($n = 0; $n < $napCount; $n++) {
                [$nh, $nm, $dur] = $napTimes[$n];
                $napStart = $date->copy()->setTime($nh, $nm);
                SleepRecord::create([
                    'baby_id' => $baby->id,
                    'started_at' => $napStart,
                    'ended_at' => $napStart->copy()->addMinutes($dur),
                    'type' => 'nap',
                    'quality' => rand(3, 5),
                ]);
            }
        }

        // ---------- BESLENME KAYITLARI (son 14 gün - sadece emzirme) ----------
        for ($day = 13; $day >= 0; $day--) {
            $date = Carbon::today()->subDays($day);

            // Günde 8-10 emzirme (her 2-3 saatte bir)
            $feedTimes = [1, 3, 6, 8, 10, 12, 14, 16, 18, 20];
            $feedCount = rand(8, 10);
            for ($f = 0; $f < $feedCount; $f++) {
                $fh = $feedTimes[$f] ?? rand(6, 22);
                $t = $date->copy()->setTime($fh, rand(0, 45));
                $side = rand(0, 1) ? 'breast_left' : 'breast_right';
                $dur = rand(10, 25);
                FeedingRecord::create([
                    'baby_id' => $baby->id, 'type' => $side,
                    'started_at' => $t, 'ended_at' => $t->copy()->addMinutes($dur),
                    'notes' => ($fh >= 1 && $fh <= 5) ? 'Gece beslenmesi' : null,
                ]);
            }
        }

        // ---------- BEZ KAYITLARI (son 14 gün) ----------
        for ($day = 13; $day >= 0; $day--) {
            $date = Carbon::today()->subDays($day);

            // Yenidoğan: günde 8-10 bez
            $changes = rand(8, 10);
            for ($i = 0; $i < $changes; $i++) {
                $h = rand(0, 23);
                // Yenidoğan bez rengi genellikle sarı/hardal
                $types = ['wet', 'wet', 'wet', 'both', 'both', 'dirty'];
                $type = $types[array_rand($types)];
                $colors = ['yellow', 'yellow', 'yellow', 'mustard', 'mustard'];
                DiaperRecord::create([
                    'baby_id' => $baby->id,
                    'changed_at' => $date->copy()->setTime($h, rand(0, 55)),
                    'type' => $type,
                    'color' => ($type !== 'wet') ? $colors[array_rand($colors)] : null,
                ]);
            }
        }

        // ---------- AI SOHBET ----------
        $this->seedAiConversations($baby, $user, [
            ['Yusuf cok sik uyaniyor gece 3-4 kez normal mi?', '2.5 aylik bir bebek icin gece 3-4 kez uyanma tamamen normal! Bu yasta midelerinin kapasitesi kucuk oldugu icin sik beslenme ihtiyaci duyarlar. Genellikle 3-4 aydan sonra gece uyku bloklari uzamaya baslar. Sabir ve tutarlilik onemli.', 'sleep', 'night_waking', 2],
            ['Ne zaman uykusunu uzatir?', '3-4 ay civarinda bebekler gece 5-6 saatlik bloklar halinde uyumaya baslar. Yusuf su an 2.5 aylik, biraz daha sabir. Gunduz-gece ayrimi icin: gunduz isikli ortam, gece karanlik ve sessiz. Bu sirkadiyen ritmlerin olusmasina yardimci olur.', 'sleep', 'sleep_pattern', 1],
            ['Emzirme suresi ne kadar olmali?', 'Bu yasta tek goguste 10-20 dakika emzirme yeterlidir. Yusuf gunluk 8-10 kez emiyorsa bu ideal. Kilo alimi iyi gorunuyor (dogumda 3.5 kg, 2 ayda 5.4 kg). Islak bez sayisi gunde 6+ ise hidrasyon yeterli demektir.', 'feeding', 'breastfeeding', 1],
        ]);

        // ---------- AI INSIGHTS ----------
        AiInsight::create([
            'baby_id' => $baby->id, 'user_id' => $user->id,
            'category' => 'sleep', 'subcategory' => 'night_waking',
            'question_summary' => 'Gece sik uyanma endisesi',
            'ai_recommendation' => '2.5 aylik icin normal, 3-4 ayda uzayacak',
            'tags' => ['uyku', 'gece', 'yenidogan'],
            'concern_level' => 2,
        ]);
        AiInsight::create([
            'baby_id' => $baby->id, 'user_id' => $user->id,
            'category' => 'feeding', 'subcategory' => 'breastfeeding',
            'question_summary' => 'Emzirme suresi ve sikligi',
            'ai_recommendation' => 'Gunluk 8-10 emzirme, tek goguste 10-20 dk yeterli',
            'tags' => ['emzirme', 'beslenme', 'siklík'],
            'concern_level' => 1,
        ]);
    }

    // ================================================================
    // AI SOHBET YARDIMCI
    // ================================================================
    private function seedAiConversations(Baby $baby, User $user, array $conversations): void
    {
        foreach ($conversations as $idx => [$question, $answer, $category, $subcat, $concern]) {
            $conv = AiConversation::create([
                'user_id' => $user->id,
                'baby_id' => $baby->id,
                'title' => mb_substr($question, 0, 50),
                'created_at' => now()->subDays(count($conversations) - $idx),
                'updated_at' => now()->subDays(count($conversations) - $idx),
            ]);

            AiMessage::create([
                'conversation_id' => $conv->id,
                'role' => 'user',
                'content' => $question,
                'created_at' => $conv->created_at,
            ]);

            AiMessage::create([
                'conversation_id' => $conv->id,
                'role' => 'assistant',
                'content' => $answer,
                'tokens_used' => rand(200, 500),
                'created_at' => $conv->created_at->addSeconds(3),
            ]);
        }
    }
}
