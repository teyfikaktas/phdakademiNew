<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StaticPageController extends Controller
{
    /**
     * Ana sayfa
     */
    public function home()
    {
        return view('home');
    }

    /**
     * Hakkımızda sayfası
     */
    public function about()
    {
        $data = [
            'title' => 'Hakkımızda - PhD Akademi',
            'description' => 'PhD Akademi olarak akademik başarınız için çalışıyoruz',
        ];
        
        return view('static.about', $data);
    }

    /**
     * İletişim sayfası
     */
    public function contact()
    {
        $data = [
            'title' => 'İletişim - PhD Akademi',
            'description' => 'Bizimle iletişime geçin',
        ];
        
        return view('static.contact', $data);
    }

    /**
     * Mesafeli Satış Sözleşmesi
     */
    public function mesafeliSatisSozlesmesi()
    {
        $data = [
            'title' => 'Mesafeli Satış Sözleşmesi - PhD Akademi',
            'description' => 'Mesafeli satış sözleşmesi koşulları ve cayma hakkı bilgileri',
            // Sözleşme için gerekli bilgiler
            'satici' => [
                'unvan' => 'PhD Akademi Eğitim Danışmanlık Ltd. Şti.',
                'adres' => 'Örnek Mahallesi, Akademi Sokak No:123, İstanbul',
                'telefon' => '+90 (212) 555 00 00',
                'fax' => '+90 (212) 555 00 01',
                'email' => 'info@phdakademi.com',
            ],
            'siteadi' => 'www.phdakademi.com',
            'sirketadi' => 'PhD Akademi',
        ];
        
        return view('static.mesafeli-satis-sozlesmesi', $data);
    }
    
    /**
     * Üyelik Sözleşmesi (GÜNCELLENDİ)
     */
    public function uyelikSozlesmesi()
    {
        $data = [
            'title' => 'Üyelik Sözleşmesi - PhD Akademi',
            'description' => 'www.phdakademi.com üyelik sözleşmesi hükümleri',
            // Sözleşme için gerekli statik bilgiler PHD AKADEMİ'ye uyarlandı
            'satici' => [
                'unvan' => 'PHD AKADEMİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ',
                'adres' => 'Niğde Ömer Halisdemir Üniversitesi Teknopark A.Ş. Merkez Yerleşke, Bor Yolu Üzeri /Niğde',
                'yetkili_mahkeme' => 'Eskişehir Mahkemeleri ve İcra Daireleri',
            ],
            'siteadi' => 'www.phdakademi.com',
        ];
        
        return view('static.uyelik-sozlesmesi', $data);
    }

    /**
     * Gizlilik Politikası
     */
    public function gizlilikPolitikasi()
    {
        $data = [
            'title' => 'Gizlilik Politikası - PhD Akademi',
            'description' => 'Kişisel verilerinizin korunması hakkında bilgiler',
        ];
        
        return view('static.gizlilik-politikasi', $data);
    }

    /**
     * Kullanım Koşulları
     */
    public function kullanimKosullari()
    {
        $data = [
            'title' => 'Kullanım Koşulları - PhD Akademi',
            'description' => 'Platform kullanım koşulları ve kuralları',
        ];
        
        return view('static.kullanim-kosullari', $data);
    }

    /**
     * KVKK Aydınlatma Metni
     */
    public function kvkk()
    {
        // KVKK Aydınlatma Metni için veriler burada tanımlanabilir, 
        // ancak metin statik olduğu için sadece başlık/açıklama yeterli olabilir.
        $data = [
            'title' => 'KVKK Aydınlatma Metni - PhD Akademi',
            'description' => 'Kişisel verilerin korunması kanunu aydınlatma metni',
        ];
        
        return view('static.kvkk', $data);
    }

    /**
     * Çerez Politikası
     */
    public function cerezPolitikasi()
    {
        $data = [
            'title' => 'Çerez Politikası - PhD Akademi',
            'description' => 'Web sitesinde kullanılan çerezler hakkında bilgiler',
        ];
        
        return view('static.cerez-politikasi', $data);
    }

    /**
     * SSS (Sıkça Sorulan Sorular)
     */
    public function sss()
    {
        $data = [
            'title' => 'Sıkça Sorulan Sorular - PhD Akademi',
            'description' => 'En çok sorulan sorular ve cevapları',
            'faqs' => [
                [
                    'category' => 'Genel',
                    'questions' => [
                        [
                            'question' => 'PhD Akademi nedir?',
                            'answer' => 'PhD Akademi, YDS, YÖKDİL, TOEFL ve IELTS gibi akademik sınavlara hazırlık için online eğitim platformudur.',
                        ],
                        [
                            'question' => 'Nasıl kayıt olabilirim?',
                            'answer' => 'Web sitemizden veya mobil uygulamamızdan kolayca kayıt olabilirsiniz.',
                        ],
                    ],
                ],
                [
                    'category' => 'Eğitim',
                    'questions' => [
                        [
                            'question' => 'Canlı dersler var mı?',
                            'answer' => 'Evet, uzman eğitmenlerimizle canlı video derslerimiz bulunmaktadır.',
                        ],
                        [
                            'question' => 'Kayıtlı derslere erişebilir miyim?',
                            'answer' => 'Tüm canlı dersler kaydedilir ve istediğiniz zaman izleyebilirsiniz.',
                        ],
                    ],
                ],
                [
                    'category' => 'Ödeme',
                    'questions' => [
                        [
                            'question' => 'Hangi ödeme yöntemlerini kabul ediyorsunuz?',
                            'answer' => 'Kredi kartı, banka havalesi ve EFT ile ödeme yapabilirsiniz.',
                        ],
                        [
                            'question' => 'Taksit imkanı var mı?',
                            'answer' => 'Evet, kredi kartı ile taksit imkanı sunuyoruz.',
                        ],
                    ],
                ],
            ],
        ];
        
        return view('static.sss', $data);
    }

    /**
     * Kurslar sayfası
     */
    public function kurslar()
    {
        $data = [
            'title' => 'Kurslarımız - PhD Akademi',
            'description' => 'Tüm kurs programlarımızı keşfedin',
            'courses' => [
                [
                    'id' => 'level1',
                    'name' => 'Level 1',
                    'description' => 'İngilizceyi sıfırdan öğrenmek isteyenler için',
                    'duration' => '3 Ay',
                    'level' => 'Başlangıç',
                    'image' => 'level1cover.png',
                ],
                [
                    'id' => 'level2',
                    'name' => 'Level 2',
                    'description' => 'Temel seviyeden ileri seviyeye geçiş',
                    'duration' => '3 Ay',
                    'level' => 'Orta',
                    'image' => 'level2cover.png',
                ],
                [
                    'id' => 'level3',
                    'name' => 'Level 3',
                    'description' => 'Akademik düzeye geçiş',
                    'duration' => '3 Ay',
                    'level' => 'İleri',
                    'image' => 'level3cover.png',
                ],
                [
                    'id' => 'saglik0',
                    'name' => 'Sağlık Bilimleri 0',
                    'description' => 'Tıp İngilizcesine giriş',
                    'duration' => '2 Ay',
                    'level' => 'Başlangıç',
                    'image' => 'saglik0cover.png',
                ],
                [
                    'id' => 'saglik1',
                    'name' => 'Sağlık Bilimleri 1',
                    'description' => 'YÖKDİL Sağlık hazırlık',
                    'duration' => '3 Ay',
                    'level' => 'İleri',
                    'image' => 'saglik1cover.png',
                ],
            ],
        ];
        
        return view('static.kurslar', $data);
    }

    /**
     * Başvuru formu
     */
    public function basvuru()
    {
        $data = [
            'title' => 'Başvuru Formu - PhD Akademi',
            'description' => 'Ücretsiz danışmanlık için başvurun',
        ];
        
        return view('static.basvuru', $data);
    }
    // app/Http/Controllers/StaticPageController.php içine eklenecek
    /**
     * Kaynaklar sayfası (YENİ EKLENEN METOT)
     */
    public function kaynaklar()
    {
        $data = [
            'title' => 'Kaynaklarımız - PhD Akademi',
            'description' => 'Tüm kurs programlarımızı ve kitaplarımızı keşfedin',
            'courses' => [
                [
                    'id' => 'level1',
                    'name' => 'Level 1',
                    'description' => 'İngilizceyi sıfırdan öğrenmek isteyenler için temel gramer ve 1650 kelimelik başlangıç seti.',
                    'duration' => '3 Ay',
                    'level' => 'Başlangıç (A1-A2)',
                    'image' => 'level1cover.png',
                    'details' => [
                        'Hedef Sınav Puanı' => '40-50',
                        'Temel İçerik' => 'Temel Gramer, 1650 Kelime, Basit Okuma Metinleri',
                        'Dahil Olan Uygulama' => 'Kelibu (Temel Seviye)',
                    ]
                ],
                [
                    'id' => 'level2',
                    'name' => 'Level 2',
                    'description' => 'Temel seviyeyi pekiştirip ileri seviyeye geçişi sağlayan, okuma ve çeviri ağırlıklı orta düzey set.',
                    'duration' => '3 Ay',
                    'level' => 'Orta (B1-B2)',
                    'image' => 'level2cover.png',
                    'details' => [
                        'Hedef Sınav Puanı' => '55-70',
                        'Temel İçerik' => 'Orta Düzey Gramer Tekrarı, Çeviri Metinleri, Soru Çözme Teknikleri',
                        'Dahil Olan Uygulama' => 'Kelibu (Orta Seviye)',
                    ]
                ],
                [
                    'id' => 'level3',
                    'name' => 'Level 3',
                    'description' => 'Akademik düzeydeki sosyal, sağlık ve fen alanlarında uzmanlaşma ve yüksek sınav puanı hedefi.',
                    'duration' => '3 Ay',
                    'level' => 'İleri (C1)',
                    'image' => 'level3cover.png',
                    'details' => [
                        'Hedef Sınav Puanı' => '70+',
                        'Temel İçerik' => 'Akademik Metin Analizi, İleri Düzey Kelimeler (3000+), Akademik Çeviri',
                        'Dahil Olan Uygulama' => 'Kelibu (Akademik Seviye)',
                    ]
                ],
                [
                    'id' => 'saglik0',
                    'name' => 'Sağlık Bilimleri 0',
                    'description' => 'Tıp ve sağlık alanında İngilizceye sıfırdan başlayanlar için temel tıp İngilizcesi ve basit metinler.',
                    'duration' => '2 Ay',
                    'level' => 'Başlangıç/Tıp Giriş',
                    'image' => 'saglik0cover.png',
                    'details' => [
                        'Hedef Sınav' => 'TIPDİL / YÖKDİL Sağlık Temel',
                        'Temel İçerik' => 'Temel Tıp Kelimeleri, Basit Sağlık Metinleri',
                        'Dahil Olan Uygulama' => 'Kelibu (Tıp Temel Seviye)',
                    ]
                ],
                [
                    'id' => 'saglik1',
                    'name' => 'Sağlık Bilimleri 1',
                    'description' => 'YÖKDİL Sağlık ve TIPDİL sınavlarına akademik düzeyde hazırlık, ileri düzey tıbbi metin analizi.',
                    'duration' => '3 Ay',
                    'level' => 'İleri/Tıp Uzmanlık',
                    'image' => 'saglik1cover.png',
                    'details' => [
                        'Hedef Sınav' => 'YÖKDİL Sağlık / TIPDİL (Yüksek Puan)',
                        'Temel İçerik' => 'İleri Tıbbi Makale Çözümlemeleri, Klinik Terminoloji',
                        'Dahil Olan Uygulama' => 'Kelibu (Tıp İleri Seviye)',
                    ]
                ],
            ],
        ];
        
        return view('static.kaynaklar', $data);
    }

    /**
     * Başvuru formu gönderimi
     */
    public function basvuruSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'course' => 'required|string',
            'message' => 'nullable|string|max:1000',
        ]);

        // Burada başvuruyu veritabanına kaydet
        // Mail gönder vs.

        return redirect()->back()->with('success', 'Başvurunuz alınmıştır. En kısa sürede sizinle iletişime geçeceğiz.');
    }

    /**
     * İletişim formu gönderimi
     */
    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Burada mesajı veritabanına kaydet veya mail gönder

        return redirect()->back()->with('success', 'Mesajınız iletilmiştir. En kısa sürede size dönüş yapacağız.');
    }
}