<?php

namespace Database\Seeders;

use App\Models\SupportTicket;
use App\Models\SupportTicketReply;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SupportTicketSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@admin.com')->first()
            ?? User::where('is_admin', true)->first();

        // Destek talepleri oluşturulacak kullanıcılar (ilk 5 non-admin)
        $users = User::where('is_admin', false)->limit(5)->get();

        if ($users->isEmpty()) {
            $this->command->warn('Kullanıcı bulunamadı. Önce AdminSeeder veya DemoDataSeeder çalıştırın.');
            return;
        }

        $tickets = [
            [
                'subject'  => 'Uyku takibi sayfası açılmıyor',
                'message'  => "Merhaba,\n\nBugün sabahtan beri uyku takibi sayfasına giremiyorum. Sayfaya tıkladığımda beyaz ekran geliyor ve yükleme simgesi dönmeden duruyor.\n\nTarayıcı: Chrome (güncel)\nCihaz: iPhone 14 Pro\n\nYardımınızı bekliyorum.",
                'status'   => 'open',
                'priority' => 'high',
                'created_at' => Carbon::now()->subDays(2),
                'replies'  => [],
            ],
            [
                'subject'  => 'Bebek ekleme formu kaydolmuyor',
                'message'  => "Selam,\n\nYeni bebek eklemek istiyorum ama formu doldurarak kaydet tuşuna basınca hiçbir şey olmuyor. Hata mesajı da çıkmıyor, form boşalıyor ve bebek eklenmiyor.\n\nSayfayı birkaç kez yeniledim, farklı tarayıcı denedim (Firefox ve Safari) ama sonuç değişmedi. Ne yapmalıyım?",
                'status'   => 'answered',
                'priority' => 'urgent',
                'created_at' => Carbon::now()->subDays(5),
                'replies'  => [
                    [
                        'is_admin' => true,
                        'message'  => "Merhaba,\n\nBu sorunu raporladığınız için teşekkürler. Sistemimizde bebek ekleme formunda geçici bir sorun tespit ettik ve düzelttik.\n\nLütfen tarayıcı önbelleğinizi temizleyip tekrar deneyin. Sorun devam ederse bize tekrar yazabilirsiniz.\n\nİyi günler dileriz.",
                        'created_at' => Carbon::now()->subDays(4),
                    ],
                    [
                        'is_admin' => false,
                        'message'  => "Teşekkürler, önbelleği temizledim ve şimdi çalışıyor! Hızlı yanıt için sağolun.",
                        'created_at' => Carbon::now()->subDays(3)->subHours(20),
                    ],
                ],
            ],
            [
                'subject'  => 'Premium abonelik ücretlendirildi ama özellikler açılmadı',
                'message'  => "İyi günler,\n\nDün gece premium aboneliği satın aldım. Kredi kartımdan ücret kesildi (işlem referansı: TXN-2024-8841) ancak hesabımda hâlâ premium özellikler görünmüyor.\n\nAI koçu ile sınırsız sohbet ve analiz raporları kullanamıyorum. Bu konuda acil yardıma ihtiyacım var.",
                'status'   => 'in_progress',
                'priority' => 'urgent',
                'created_at' => Carbon::now()->subDays(1),
                'replies'  => [
                    [
                        'is_admin' => true,
                        'message'  => "Merhaba,\n\nÖncelikle yaşadığınız sorun için özür dileriz. Ödeme kaydınızı sistemimizde kontrol ediyoruz. 24 saat içinde hesabınızın premium özelliklerini aktif hale getireceğiz.\n\nHerhangi bir sorunuz olursa lütfen bu talep üzerinden bize yazın.",
                        'created_at' => Carbon::now()->subHours(18),
                    ],
                ],
            ],
            [
                'subject'  => 'Karanlık mod mobilde düzgün çalışmıyor',
                'message'  => "Merhaba,\n\nUygulama gerçekten çok güzel olmuş, tebrikler! Küçük bir sorun fark ettim: mobil cihazda (Android) karanlık mod açık olduğunda bazı sayfaların arka planı beyaz kalıyor, metin okunaksız oluyor.\n\nÖzellikle beslenme takibi ve büyüme grafiği sayfalarında bu sorun belirgin.",
                'status'   => 'open',
                'priority' => 'normal',
                'created_at' => Carbon::now()->subDays(3),
                'replies'  => [],
            ],
            [
                'subject'  => 'Veri dışa aktarma (PDF/Excel) nasıl yapılıyor?',
                'message'  => "Selam,\n\nBebeğimin büyüme ve uyku verilerini doktora götürmek istiyorum. PDF veya Excel olarak dışa aktarma özelliği var mı? Menülerde bulamadım.",
                'status'   => 'answered',
                'priority' => 'low',
                'created_at' => Carbon::now()->subDays(7),
                'replies'  => [
                    [
                        'is_admin' => true,
                        'message'  => "Merhaba,\n\nŞu an için direkt dışa aktarma özelliğimiz bulunmamakla birlikte yol haritamızda var ve yakın zamanda ekleyeceğiz.\n\nGeçici çözüm olarak analitik sayfasını tarayıcınızın yazdır (Ctrl+P) fonksiyonuyla PDF olarak kaydedebilirsiniz.\n\nİstediğiniz özelliği bildirdiğiniz için teşekkür ederiz, bu tip geri bildirimler geliştirme önceliklerimizi şekillendiriyor.",
                        'created_at' => Carbon::now()->subDays(6),
                    ],
                ],
            ],
            [
                'subject'  => 'Bildirimler gelmiyor (iOS)',
                'message'  => "Merhaba,\n\nBildirim ayarlarından tüm bildirimleri açık konuma getirdim ama hiç bildirim almıyorum. iPhone 13, iOS 17.4 kullanıyorum.\n\nTarayıcı bildirim izni de verilmiş durumda. Sorun ne olabilir?",
                'status'   => 'open',
                'priority' => 'normal',
                'created_at' => Carbon::now()->subHours(8),
                'replies'  => [],
            ],
            [
                'subject'  => 'Şifremi sıfırlama e-postası gelmiyor',
                'message'  => "İyi akşamlar,\n\nŞifremi unuttum, sıfırlama bağlantısı istedim ama e-posta gelmedi. Spam klasörüne de baktım, yok. 3 kez denedim.\n\nE-posta adresim: kullanici@gmail.com",
                'status'   => 'closed',
                'priority' => 'high',
                'created_at' => Carbon::now()->subDays(10),
                'replies'  => [
                    [
                        'is_admin' => true,
                        'message'  => "Merhaba,\n\nSistemimizde e-posta servisinde geçici bir kesinti yaşandığını tespit ettik. Şu an düzelmiş durumda. Yeni bir sıfırlama isteği gönderirseniz e-postanız ulaşacaktır.\n\nEğer yine gelmezse lütfen bildirin, manuel olarak yardımcı olalım.",
                        'created_at' => Carbon::now()->subDays(9),
                    ],
                    [
                        'is_admin' => false,
                        'message'  => "Tekrar denedim, geldi! Teşekkürler.",
                        'created_at' => Carbon::now()->subDays(9)->addHours(2),
                    ],
                    [
                        'is_admin' => true,
                        'message'  => "Harika! Başka bir sorunuz olursa yardımcı olmaktan memnuniyet duyarız. Talebi kapatıyoruz.",
                        'created_at' => Carbon::now()->subDays(9)->addHours(3),
                    ],
                ],
            ],
            [
                'subject'  => 'Grafiklerde tarih aralığı filtrelemesi',
                'message'  => "Merhaba,\n\nAnalitik sayfasındaki grafiklerde tarih aralığı seçemiyorum. Sadece 'Son 7 gün' ve 'Son 30 gün' seçenekleri var. Özel tarih aralığı seçebilmek veya en azından 3 aylık/6 aylık seçenek olsa çok işe yarardı.",
                'status'   => 'answered',
                'priority' => 'low',
                'created_at' => Carbon::now()->subDays(4),
                'replies'  => [
                    [
                        'is_admin' => true,
                        'message'  => "Merhaba,\n\nÖneriniz için teşekkürler! Özel tarih aralığı seçimi gerçekten kullanışlı bir özellik. Bunu geliştirme ekibimize ilettik ve bir sonraki güncellemede eklemeyi planlıyoruz.\n\nGeri bildiriminiz için teşekkürler.",
                        'created_at' => Carbon::now()->subDays(3)->subHours(12),
                    ],
                ],
            ],
        ];

        foreach ($tickets as $i => $ticketData) {
            $user = $users[$i % $users->count()];

            $ticket = SupportTicket::create([
                'user_id'    => $user->id,
                'subject'    => $ticketData['subject'],
                'message'    => $ticketData['message'],
                'status'     => $ticketData['status'],
                'priority'   => $ticketData['priority'],
                'created_at' => $ticketData['created_at'],
                'updated_at' => $ticketData['created_at'],
            ]);

            foreach ($ticketData['replies'] as $replyData) {
                $replyUser = $replyData['is_admin'] ? ($admin ?? $user) : $user;

                SupportTicketReply::create([
                    'ticket_id'  => $ticket->id,
                    'user_id'    => $replyUser->id,
                    'message'    => $replyData['message'],
                    'is_admin'   => $replyData['is_admin'],
                    'created_at' => $replyData['created_at'],
                    'updated_at' => $replyData['created_at'],
                ]);

                if ($replyData['is_admin']) {
                    $ticket->update(['last_replied_at' => $replyData['created_at']]);
                }
            }
        }

        $this->command->info('8 adet demo destek talebi oluşturuldu.');
    }
}
