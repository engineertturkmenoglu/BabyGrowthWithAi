<?php

namespace Database\Seeders;

use App\Models\SupportReplyTemplate;
use App\Models\User;
use Illuminate\Database\Seeder;

class SupportReplyTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@admin.com')->first()
            ?? User::where('is_admin', true)->first();

        $authorId = $admin?->id;

        $templates = [
            [
                'title' => 'Karşılama / Bilgi Alındı',
                'body'  => "Merhaba,\n\nTalebiniz tarafımıza ulaştı, en kısa sürede inceleyip dönüş yapacağız. Anlayışınız için teşekkür ederiz.\n\nİyi günler dileriz.",
            ],
            [
                'title' => 'Önbellek Temizleme Önerisi',
                'body'  => "Merhaba,\n\nYaşadığınız sorun büyük olasılıkla tarayıcı önbelleğinden kaynaklanıyor. Lütfen aşağıdaki adımları deneyin:\n\n1. Tarayıcı ayarlarından önbelleği temizleyin\n2. Sayfayı zorla yenileyin (Ctrl+Shift+R / Cmd+Shift+R)\n3. Farklı bir tarayıcıda tekrar deneyin\n\nSorun devam ederse lütfen bize tekrar yazın.",
            ],
            [
                'title' => 'Şifre Sıfırlama Yardımı',
                'body'  => "Merhaba,\n\nŞifre sıfırlama bağlantısı için:\n\n1. Giriş sayfasında 'Şifremi Unuttum' bağlantısına tıklayın\n2. Kayıtlı e-posta adresinizi girin\n3. Spam klasörünü de kontrol edin\n\nE-posta yine ulaşmazsa lütfen kayıtlı e-posta adresinizi bizimle paylaşın, manuel olarak yardımcı olalım.",
            ],
            [
                'title' => 'Premium Aktivasyon İncelemesi',
                'body'  => "Merhaba,\n\nÖdeme kaydınızı kontrol ediyoruz. 24 saat içerisinde hesabınızdaki premium özelliklerini aktif hale getireceğiz.\n\nSüreçle ilgili güncellemeleri bu talep üzerinden ileteceğiz. Anlayışınız için teşekkürler.",
            ],
            [
                'title' => 'Geri Bildirim Teşekkürü',
                'body'  => "Merhaba,\n\nDeğerli geri bildiriminiz için teşekkür ederiz. Bu öneriyi geliştirme ekibimize ilettik ve yol haritamıza ekledik.\n\nKullanıcı geri bildirimleri ürünümüzü şekillendiren en önemli kaynak — katkınız için minnettarız.",
            ],
            [
                'title' => 'Çözüldü / Kapatılıyor',
                'body'  => "Merhaba,\n\nSorunun çözüldüğünü teyit ettiğiniz için teşekkürler. Talebi kapatıyoruz; başka bir sorunuz olursa yeni talep oluşturmaktan çekinmeyin.\n\nİyi günler dileriz.",
            ],
        ];

        foreach ($templates as $tpl) {
            SupportReplyTemplate::firstOrCreate(
                ['title' => $tpl['title']],
                ['body' => $tpl['body'], 'user_id' => $authorId]
            );
        }
    }
}
