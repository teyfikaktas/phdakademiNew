@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white py-16 px-4 sm:px-6 lg:px-8 font-serif text-gray-800 antialiased">
    <div class="max-w-4xl mx-auto">

        <header class="text-center mb-16 border-b border-gray-300 pb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2 tracking-wide">
                ÇEREZ POLİTİKASI
            </h1>
            <p class="text-lg text-gray-600 font-light italic mt-4">
                PHD AKADEMİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ
            </p>
        </header>

        <div class="space-y-12">
            
            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">1.</span> GİRİŞ VE AMAÇ
                </h2>
                <div class="text-gray-700 leading-relaxed space-y-4 text-base bg-gray-50 p-6 rounded-lg border border-gray-200">
                    <p>**PHD AKADEMİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ** ("ŞİRKET") olarak, **www.phdakademi.com** ve diğer online platformlarımızda çerez (cookie) kullanımına ilişkin politikamız, 6698 sayılı Kişisel Verilerin Korunması Kanunu ("KVKK") ve ilgili mevzuata uygun olarak sizleri bilgilendirmek amacıyla hazırlanmıştır.</p>
                    <p>Bu politika, web sitemizi ziyaretiniz sırasında cihazınıza yerleştirilen çerez türlerini, amaçlarını ve bu çerezleri nasıl kontrol edebileceğinizi açıklamaktadır.</p>
                </div>
            </section>

            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">2.</span> ÇEREZ (COOKIE) NEDİR?
                </h2>
                <div class="text-gray-700 leading-relaxed text-base">
                    <p>Çerezler, bir web sitesini ziyaret ettiğinizde cihazınızda depolanan küçük metin dosyalarıdır. Bu dosyalar, web sitesinin sizi hatırlamasını, oturumunuzu açık tutmasını veya tercihlerinizi saklamasını sağlar.</p>
                    <p class="mt-4">Çerezler, cihazınıza veya dosyalara zarar vermez ve kişisel olarak sizi tanımlayamaz; ancak tarama geçmişinize dair bilgi toplayabilir.</p>
                </div>
            </section>

            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">3.</span> ÇEREZ KULLANIM AMAÇLARI
                </h2>
                <div class="text-gray-700 leading-relaxed space-y-6 text-base">
                    
                    <div class="bg-gray-50 p-5 border border-gray-200 rounded-lg">
                        <p class="font-bold text-gray-800 mb-2">3.1 Zorunlu (Kesinlikle Gerekli) Çerezler:</p>
                        <p class="text-sm">Bu çerezler, web sitesinin temel fonksiyonları için gereklidir ve sistemlerimizde kapatılamaz. Örneğin, kullanıcı oturumlarını yönetmek, sepete ürün eklemek veya güvenli alanlara erişimi sağlamak için kullanılır.</p>
                    </div>

                    <div class="bg-gray-50 p-5 border border-gray-200 rounded-lg">
                        <p class="font-bold text-gray-800 mb-2">3.2 Performans ve Analiz Çerezleri:</p>
                        <p class="text-sm">Web sitesinin işleyişini analiz etmek, site ziyaretçilerinin sayısını ve trafiğini izlemek için kullanılır. Bu, hizmetlerimizi geliştirmemiz ve kullanıcı deneyimini iyileştirmemiz için kritik bilgiler sağlar.</p>
                    </div>

                    <div class="bg-gray-50 p-5 border border-gray-200 rounded-lg">
                        <p class="font-bold text-gray-800 mb-2">3.3 Fonksiyonel Çerezler:</p>
                        <p class="text-sm">Kullanıcı tercihlerini (dil seçimi, bölge vb.) hatırlayarak size daha kişiselleştirilmiş bir deneyim sunmak için kullanılır. Bu çerezler olmadan, web sitesinin bazı özellikleri kullanılamayabilir.</p>
                    </div>

                    <div class="bg-gray-50 p-5 border border-gray-200 rounded-lg">
                        <p class="font-bold text-gray-800 mb-2">3.4 Hedefleme ve Reklam Çerezleri:</p>
                        <p class="text-sm">Sizin ve ilgi alanlarınızla daha alakalı reklamları sunmak için kullanılır. Ayrıca, bir reklamı görme sıklığınızı sınırlamak ve reklam kampanyasının etkinliğini ölçmek için de kullanılır.</p>
                    </div>
                </div>
            </section>
            
            <section class="mb-16">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">4.</span> ÇEREZLERİ KONTROL ETME VE SİLME
                </h2>
                <div class="text-gray-700 leading-relaxed space-y-4 text-base">
                    <p>Çoğu internet tarayıcısı çerezleri otomatik olarak kabul eder. Ancak, çerezleri kabul etme, reddetme veya çerez gönderildiğinde uyarı alma konusunda tarayıcınızı ayarlayabilirsiniz.</p>
                    <p class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-800 p-4 rounded-lg text-sm">
                        **Uyarı:** Çerezleri reddetmeniz durumunda, web sitemizin bazı özelliklerinin ve hizmetlerinin tam olarak çalışmayabileceğini unutmayınız.
                    </p>
                    <p>Farklı tarayıcılarda çerez yönetim ayarları genellikle tarayıcının "Ayarlar", "Yardım" veya "Seçenekler" menüsü altında bulunur.</p>
                </div>
            </section>
            
            <section class="mb-10 pt-8 border-t border-gray-300">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">5.</span> YÜRÜRLÜK VE İLETİŞİM
                </h2>
                <div class="text-gray-700 leading-relaxed text-base">
                    <p>Bu Çerez Politikası, **ŞİRKET** tarafından gerektiğinde güncellenebilir. Güncel Politika, sitede yayımlandığı tarihte yürürlüğe girer.</p>
                    <p class="mt-4">Çerez Politikası ile ilgili herhangi bir sorunuz için **info@phdakademi.com** e-posta adresi üzerinden bizimle iletişime geçebilirsiniz.</p>
                </div>
            </section>

        </div>
    </div>
</div>
@endsection