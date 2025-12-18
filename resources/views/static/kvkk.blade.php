@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white py-16 px-4 sm:px-6 lg:px-8 font-serif text-gray-800 antialiased">
    <div class="max-w-4xl mx-auto">

        <header class="text-center mb-16 border-b border-gray-300 pb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2 tracking-wide">
                KİŞİSEL VERİLERİN KORUNMASI VE İŞLENMESİNE İLİŞKİN AYDINLATMA METNİ
            </h1>
            <p class="text-lg text-gray-600 font-light italic mt-4">
                PHD AKADEMİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ
            </p>
        </header>

        <div class="space-y-12">
            
            <section class="bg-gray-50 p-6 rounded-lg border border-gray-200 text-gray-700 leading-relaxed text-base">
                <p>
                    **PHD AKADEMİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ** olarak kişisel verilerinizin (KVKK) 6698 sayılı Kanuna uygun bir şekilde toplanması, işlenmesi, aktarılması ve imhası kapsamında gizliliğinizi korumak amacıyla tüm hukuki, teknik ve idari tedbirleri aldığımızı bilmenizi istiyor, kişisel verilerinizin hangi amaçla işleneceği, hangi amaçla ve kimlere aktarılacağı, veri işleme yöntemi ve haklarınıza ilişkin sizi aydınlatmak istiyoruz.
                </p>
            </section>

            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">1.</span> VERİ SORUMLUSU
                </h2>
                <div class="text-gray-700 leading-relaxed text-base">
                    <p>6698 sayılı Kişisel Verilerin Korunması Kanunu uyarınca, kişisel verileriniz ve/veya özel nitelikli kişisel verileriniz; "Veri Sorumlusu" sıfatıyla **PHD AKADEMİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ** tarafından aşağıda açıklanan kapsamda hukuka ve dürüstlük kurallarına uygun bir şekilde kaydedilebilir, saklanabilir, işlenebilir, sınıflandırılabilir, güncellenebilir ve mevzuatın izin verdiği hallerde üçüncü taraflara aktarılabilir.</p>
                </div>
            </section>

            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">2.</span> KİŞİSEL VERİLERİN TOPLANMASI, İŞLENMESİ VE İŞLEME AMAÇLARI
                </h2>
                <div class="text-gray-700 leading-relaxed space-y-4 text-base">
                    <p>Kişisel verileriniz ve/veya özel nitelikli kişisel verileriniz **PHD AKADEMİ** ile aranızdaki ilişkiye bağlı olarak değişkenlik gösterebilmekle birlikte; otomatik ya da otomatik olmayan yöntemlerle, ŞİRKET’in tüm birimleri, kurumsal e-posta, kurumsal portal, kurumsal internet sitesi, sosyal medya mecraları, mobil uygulamalar ve benzeri vasıtalarla sözlü, yazılı ya da elektronik olarak toplanarak işlenebilecektir.</p>
                    
                    <div class="bg-gray-50 p-5 border border-gray-200 rounded-lg">
                        <p class="font-bold text-gray-800 mb-2">İşleme Amaçları, sınırlı olmamak üzere:</p>
                        <ul class="list-decimal list-inside ml-4 space-y-3">
                            <li>Hizmetlerimizi araştırmak, geliştirmek, doğrudan sizinle irtibat kurmak, eğitim-öğretim faaliyetleri hakkında bilgilendirmek, tanıtım / reklam / duyuru yapmak.</li>
                            <li>Eğitim-öğretim ile ilgili tüm mevzuat ve Milli Eğitim Bakanlığı yükümlülüklerini yerine getirmek.</li>
                            <li>Hizmet kalitesinin yükseltilmesi, ölçme değerlendirme ve başarı takibi yapılması.</li>
                            <li>Can ve mal güvenliğinin korunması da dâhil olmak üzere; yasal yükümlülüklerin ve yetkili idari kuruluşların taleplerinin yerine getirilmesi.</li>
                            <li>ŞİRKET’in ticari ve iş stratejilerinin belirlenmesi, finans, satın alma, İK ve hukuki operasyonların yönetimi.</li>
                            <li>Sözleşmesel ilişki kurduğu tüm gerçek ve tüzel kişilerle sözleşmelerden kaynaklanan hak ve yükümlülüklerin yerine getirilmesi.</li>
                            <li>ŞİRKET’İN sunmuş olduğu bilgi teknolojileri hizmetlerinin (kurumsal e-posta, online eğitim vb.) kullanılması.</li>
                        </ul>
                    </div>
                    
                    <p class="font-bold text-gray-800">Toplanan Veri Kategorileri:</p>
                    <p class="text-sm">Kimlik, iletişim, eğitim, meslek, fotoğraf, sağlık, burs, aile, mali, SGK, özgeçmiş, ikametgah, internet erişim ve ŞİRKET'e giriş-çıkış bilgileriniz.</p>
                </div>
            </section>

            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">3.</span> İŞLENEN KİŞİSEL VERİLERİN AKTARILMASI
                </h2>
                <div class="text-gray-700 leading-relaxed space-y-4 text-base">
                    <p>İşlenen kişisel verileriniz, yukarıda belirtilen amaçlarla sınırlı olmak üzere;</p>
                    <ul class="list-disc list-inside ml-4 space-y-2">
                        <li>Kurucuya, Milli Eğitim Bakanlığı, Sosyal Güvenlik Kurumu, Maliye gibi yasal otoriteler ve bakanlıklara, yargı mercileri gibi **kanunen yetkili kamu kurumlarına**.</li>
                        <li>Mevzuatın izin verdiği hallerde işbirliği yapılan **danışman, kuruluş, taraflara, anlaşmalı kuruluşlara** ve **ödeme sistemleri kuruluşlarına**.</li>
                    </ul>
                    <p class="mt-4">Bu aktarımlar, 6698 sayılı Kanun’un 8. ve 9. maddelerinde belirtilen kişisel veri işleme şartları ve amaçları çerçevesinde gerçekleştirilecektir.</p>
                </div>
            </section>

            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">4.</span> KİŞİSEL VERİ TOPLAMANIN YÖNTEMİ VE HUKUKİ SEBEBİ
                </h2>
                <div class="text-gray-700 leading-relaxed text-base">
                    <p>Kişisel verileriniz, doğrudan ya da dolaylı yöntemlerle her türlü sözlü, yazılı ya da elektronik ortamda toplanmaktadır.</p>
                    <p class="mt-2">Hukuki sebep olarak; Kanunu’nun 5. ve 6. maddelerinde belirtilen **sözleşmenin kurulması veya ifası**, **yasal yükümlülüklerin yerine getirilmesi** ve **meşru menfaat** gibi kişisel veri işleme şartları ve amaçları esas alınmaktadır.</p>
                </div>
            </section>

            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">5.</span> VERİ SORUMLUSUNUN YÜKÜMLÜLÜKLERİ
                </h2>
                <div class="text-gray-700 leading-relaxed space-y-4 text-base pl-6 border-l-4 border-gray-300">
                    <p><strong>5.1 Aydınlatma Yükümlülüğü:</strong> Veri Sorumlusu, verileri işlenen ilgili kişilere kimliği, amacı, aktarım alıcıları, toplama yöntemi ve KVKK kapsamındaki hakları hakkında bilgi vermekle yükümlüdür.</p>
                    <p><strong>5.2 Veri Güvenliğine İlişkin Yükümlülükler:</strong> Kişisel verilerin hukuka aykırı olarak işlenmesini ve erişilmesini önlemek, muhafazasını sağlamak amacıyla gerekli her türlü teknik ve idari tedbiri almakla yükümlüdür.</p>
                    <p><strong>5.3 Kişisel Verilerin Silinmesi, Yok Edilmesi veya Anonim Hale Getirilmesi:</strong> İşlenmesini gerektiren sebeplerin ortadan kalkması hâlinde veriler resen veya ilgili kişinin talebi üzerine veri sorumlusu tarafından silinir, yok edilir veya anonim hâle getirilir.</p>
                </div>
            </section>

            <section class="mb-16">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">6.</span> KİŞİSEL VERİ SAHİBİNİN KVKK KAPSAMINDA HAKLARI
                </h2>
                <div class="text-gray-700 leading-relaxed space-y-4 text-base">
                    <p>Kişisel veri sahipleri olarak, 6698 sayılı Kanunda belirlenen haklarınıza ait taleplerinizi **ŞİRKET**’e iletmeniz durumunda **ŞİRKET** talebi en geç **(30) otuz gün** içinde ücretsiz olarak sonuçlandıracaktır. Kişisel veri sahipleri, Kanunun 11. Maddesi uyarınca;</p>
                    
                    <ul class="list-disc list-inside ml-4 space-y-2 bg-gray-50 p-5 rounded-lg border border-gray-200">
                        <li>Kişisel veri işlenip işlenmediğini öğrenme,</li>
                        <li>Kişisel verileri işlenmişse buna ilişkin bilgi talep etme,</li>
                        <li>İşlenme amacını ve amacına uygun kullanılıp kullanılmadığını öğrenme,</li>
                        <li>Yurt içinde veya yurt dışında kişisel verilerin aktarıldığı üçüncü kişileri bilme,</li>
                        <li>Eksik veya yanlış işlenmiş olması hâlinde bunların düzeltilmesini isteme,</li>
                        <li>Silinmesini veya yok edilmesini isteme ve yapılan işlemlerin üçüncü kişilere bildirilmesini isteme,</li>
                        <li>İşlenen verilerin münhasıran otomatik sistemler vasıtasıyla analiz edilmesine itiraz etme,</li>
                        <li>Kanuna aykırı olarak işlenmesi sebebiyle zarara uğraması hâlinde zararın giderilmesini talep etme haklarına sahiptir.</li>
                    </ul>
                    
                    <p class="font-bold text-gray-800 mt-6 border-t border-gray-300 pt-4">Başvuru Yöntemi ve İletişim Bilgileri:</p>
                    <p class="text-sm">Talebinizi, kimlik bilgileriniz ile birlikte yazılı olarak veya **PHD AKADEMİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ**'nin **Niğde Ömer Halisdemir Üniversitesi Teknopark A.Ş. Merkez Yerleşke, Bor Yolu Üzeri /Niğde** adresine bizzat veya Kurumumuza ait **info@phdakademi.com** elektronik posta adresini kullanmak suretiyle iletebilirsiniz.</p>
                    
                    <p class="text-sm italic">Başvuruda Ad, Soyad, T.C. kimlik numarası (yabancılar için pasaport/kimlik numarası), tebligata esas adres, varsa bildirime esas e-posta/telefon ve talep konusu zorunludur.</p>
                </div>
            </section>

        </div>
    </div>
</div>
@endsection