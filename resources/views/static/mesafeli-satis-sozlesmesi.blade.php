@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white py-16 px-4 sm:px-6 lg:px-8 font-serif text-gray-800 antialiased">
    <div class="max-w-4xl mx-auto">

        <header class="text-center mb-16 border-b border-gray-300 pb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2 tracking-wide">
                MESAFELİ SATIŞ SÖZLEŞMESİ
            </h1>
            <p class="text-lg text-gray-600 font-light italic">
                (PHD Akademi Online Eğitim Platformu Kullanım ve Satış Koşulları)
            </p>
        </header>

        <div class="space-y-12">

            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 border-b border-indigo-400 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">I.</span> SÖZLEŞMENİN TARAFLARI
                </h2>

                <div class="grid md:grid-cols-2 gap-8 bg-gray-50 p-6 rounded-lg border border-gray-200">
                    <div class="space-y-4">
                        <h3 class="text-xl font-semibold text-gray-700 border-l-4 border-indigo-500 pl-3">A) SATICI BİLGİLERİ</h3>
                        <div class="space-y-2 text-sm text-gray-700">
                            <p><strong>Ünvanı:</strong> PHD AKADEMİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ</p>
                            <p><strong>Adres:</strong> Niğde Ömer Halisdemir Üniversitesi Teknopark A.Ş. Merkez Yerleşke, Bor Yolu Üzeri /Niğde</p>
                            <p><strong>Telefon:</strong> [phone]</p>
                            <p><strong>E-posta:</strong> info@phdakademi.com</p>
                            <p><strong>Web Sitesi:</strong> www.phdakademi.com</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-xl font-semibold text-gray-700 border-l-4 border-indigo-500 pl-3">B) ALICI BİLGİLERİ</h3>
                        <div class="space-y-2 text-sm text-gray-700">
                            <p><strong>Adı Soyadı:</strong> [full_name]</p>
                            <p><strong>T.C. Kimlik No:</strong> [tckn]</p>
                            <p><strong>Telefon:</strong> [phone]</p>
                            <p><strong>E-posta:</strong> [email]</p>
                            <p><strong>Teslimat Adresi:</strong> [delivery_address]</p>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 text-blue-800 p-4 rounded-lg mt-6 text-sm">
                    <p><strong><span class="font-bold">Not:</span></strong> Alıcı, iletişim bilgilerinin doğruluğunu ve eksiksizliğini beyan eder.</p>
                </div>
            </section>

            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-400 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">II.</span> SÖZLEŞMENİN KONUSU
                </h2>
                <div class="text-gray-700 leading-relaxed space-y-4 text-base">
                    <p><strong>2.1</strong> İşbu sözleşmenin konusu, alıcının satıcıya ait <strong>www.phdakademi.com</strong> internet sitesinden elektronik ortamda siparişini yaptığı online eğitim hizmetleri, dijital içerikler ve varsa basılı materyallerin satışı ve teslimi ile ilgili olarak 6502 sayılı Tüketicilerin Korunması Hakkındaki Kanun ve Mesafeli Sözleşmelere Dair Yönetmelik hükümleri gereğince tarafların hak ve yükümlülüklerinin saptanmasıdır.</p>
                    <p><strong>2.2</strong> Alıcı, satıcının isim, unvan, adres, telefon ve diğer iletişim bilgileri, satışa konu hizmetin temel nitelikleri, vergiler dahil satış fiyatı, ödeme şekli, teslimat koşulları ve cayma hakkı konularında açık ve anlaşılır şekilde bilgilendirildiğini, bu ön bilgileri elektronik ortamda teyit ettiğini ve sipariş verdiğini kabul ve beyan eder.</p>
                </div>
            </section>

            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-400 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">III.</span> HİZMET VE ÖDEME BİLGİLERİ
                </h2>
                <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 space-y-6">
                    <div class="border-b border-gray-300 pb-4">
                        <h4 class="font-bold text-gray-800 mb-3 text-lg">Satın Alınan Hizmet/Ürünler:</h4>
                        <div class="space-y-2 text-gray-700 font-medium text-base">
                            [all_products]
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-x-6 gap-y-3 text-sm text-gray-700">
                        <p><strong>Toplam Tutar:</strong> <span class="text-indigo-600 font-bold">[total] TL</span> (KDV Dahil)</p>
                        <p><strong>Ödeme Şekli:</strong> [payment_type]</p>
                        <p><strong>Teslimat Adresi:</strong> [delivery_address]</p>
                        <p><strong>Fatura Bilgileri:</strong> [invoice_info]</p>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-300 text-sm text-gray-600 space-y-2">
                        <p>
                            <strong>3.1</strong> Dijital içerik ve hizmetlere erişim, ödemenin onaylanmasından sonra <span class="font-bold text-indigo-600">[access_period]</span> süre ile sağlanacaktır.
                        </p>
                        <p>
                            <strong>3.2</strong> Varsa basılı materyaller, ödeme onayından sonra <span class="font-bold text-indigo-600">[delivery_days]</span> iş günü içerisinde kargo ile gönderilecektir.
                        </p>
                    </div>
                </div>
            </section>
            
            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-400 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">VI.</span> CAYMA HAKKI
                </h2>
                <div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-800 p-4 rounded-lg mb-6 text-base">
                    <p class="font-semibold">Alıcı, sözleşme tarihinden itibaren <span class="font-extrabold">14 (on dört) gün</span> içinde herhangi bir gerekçe göstermeksizin cayma hakkına sahiptir.</p>
                </div>
                <div class="text-gray-700 leading-relaxed space-y-4 text-base">
                    <p><strong>6.1</strong> Cayma hakkı, sözleşmenin kurulduğu tarihten itibaren başlar. Dijital içeriğe erişim sağlandıktan sonra cayma hakkı <strong class="text-red-600">kullanılamaz</strong>.</p>
                    <p><strong>6.2</strong> Basılı materyaller için cayma hakkının kullanılması halinde, ürünlerin ambalajı açılmamış, kullanılmamış ve satılabilir durumda olması gerekmektedir.</p>
                </div>
            </section>
            
            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-red-400 pb-2 flex items-center">
                    <span class="text-red-600 mr-2">VII.</span> CAYMA HAKKI KULLANILAMAYAN HALLER
                </h2>
                <div class="text-gray-700 leading-relaxed space-y-3 pl-6 border-l-4 border-red-500">
                    <p>Elektronik ortamda anında ifa edilen hizmetler (Online eğitim platformuna erişim sağlandıktan sonra).</p>
                    <p>Tüketicinin istediği veya açıkça kişisel ihtiyaçları doğrultusunda hazırlanmış dijital içerikler.</p>
                    <p>Ambalajı açılmış yazılım ve programlar, DVD, CD ve dijital içerikler.</p>
                    <p>Ambalajı açılmış olan basılı kitap ve kaynaklar.</p>
                </div>
            </section>
            
            <section class="mb-16">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-400 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">X.</span> YETKİLİ MAHKEME
                </h2>
                <div class="text-gray-700 leading-relaxed space-y-4 text-base">
                    <p>İşbu sözleşmeden doğan uyuşmazlıklarda, Tüketici Hakem Heyetleri ile Tüketici Mahkemeleri yetkilidir.</p>
                    <p class="mt-6 text-lg font-bold text-indigo-700 border-t border-gray-300 pt-4">
                        Siparişin gerçekleşmesi durumunda alıcı, işbu sözleşmenin tüm koşullarını kabul etmiş sayılır.
                    </p>
                </div>
            </section>

            <section class="grid md:grid-cols-2 gap-12 pt-8 mt-16 text-center">
                
                <div class="p-4">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">SATICI</h3>
                    <p class="text-gray-700 text-lg">[full_name]</p>
                    <p class="text-sm text-gray-500 mt-2">Tarih: <span class="font-medium text-gray-600">**{{ date('d.m.Y') }}**</span></p>
                    <div class="mt-4 border-t border-gray-400 w-3/4 mx-auto pt-1">
                        <p class="text-xs text-gray-500">İmza</p>
                    </div>
                </div>
                
                <div class="p-4">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">ALICI</h3>
                    <p class="text-gray-700 text-lg">PHD AKADEMİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ</p>
                    <p class="text-sm text-gray-500 mt-2">Tarih: <span class="font-medium text-gray-600">**{{ date('d.m.Y') }}**</span></p>
                    <div class="mt-4 border-t border-gray-400 w-3/4 mx-auto pt-1">
                        <p class="text-xs text-gray-500">Kaşe / İmza</p>
                    </div>
                </div>
            </section>

        </div>
    </div>
</div>
@endsection