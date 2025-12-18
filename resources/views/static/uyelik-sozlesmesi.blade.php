@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white py-16 px-4 sm:px-6 lg:px-8 font-serif text-gray-800 antialiased">
    <div class="max-w-4xl mx-auto">

        <header class="text-center mb-16 border-b border-gray-300 pb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2 tracking-wide">
                ÜYELİK SÖZLEŞMESİ
            </h1>
            <p class="text-lg text-gray-600 font-light italic">
                (PHD Akademi Online Eğitim ve Koçluk Platformu)
            </p>
        </header>

        <div class="space-y-12">

            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">1.</span> SÖZLEŞME TARAFLARI
                </h2>

                <div class="grid md:grid-cols-2 gap-8 bg-gray-50 p-6 rounded-lg border border-gray-200">
                    <div class="space-y-4">
                        <h3 class="text-xl font-semibold text-gray-700 border-l-4 border-indigo-500 pl-3">A) HİZMET SAĞLAYICI (SİTE)</h3>
                        <div class="space-y-2 text-sm text-gray-700">
                            <p><strong>Ünvan:</strong> PHD AKADEMİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ</p>
                            <p><strong>Adres:</strong> Niğde Ömer Halisdemir Üniversitesi Teknopark A.Ş. Merkez Yerleşke, Bor Yolu Üzeri /Niğde</p>
                            <p><strong>Web:</strong> www.phdakademi.com</p>
                            <p class="mt-2 text-xs italic">Bundan sonra kısaca **"PHD AKADEMİ"** veya **"SİTE"** olarak anılacaktır.</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-xl font-semibold text-gray-700 border-l-4 border-indigo-500 pl-3">B) ÜYE</h3>
                        <div class="space-y-2 text-sm text-gray-700">
                            <p>www.phdakademi.com internet sitesine üye olan her gerçek veya tüzel kişi.</p>
                            <p class="mt-2 text-xs italic">Bundan sonra kısaca **"ÜYE"** olarak anılacaktır.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">2.</span> SÖZLEŞMENİN KONUSU
                </h2>
                <div class="text-gray-700 leading-relaxed space-y-4 text-base bg-gray-50 p-5 rounded-lg border border-gray-200">
                    <p>İşbu Sözleşme'nin konusu, **PHD AKADEMİ**'nin sahip olduğu **www.phdakademi.com** internet sitesinden **ÜYE**'nin faydalanma şartlarının ve bu site üzerinden sunulan **online eğitim hizmetleri, dijital materyaller, quiz ve koçluk/danışmanlık hizmetleri** ile ilgili hak ve yükümlülüklerin belirlenmesidir.</p>
                </div>
            </section>

            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">3.</span> TARAFLARIN HAK VE YÜKÜMLÜLÜKLERİ
                </h2>
                
                <div class="space-y-6 text-gray-700 leading-relaxed text-base">
                    
                    <div class="bg-white p-5 border border-gray-200 rounded-lg">
                        <p><strong>3.1 (Genel Hak)</strong> Üyelik sonrası kullanıma açılan internet sitesi üzerindeki tüm kullanım ve tasarruf hakkı **PHD AKADEMİ**'ye aittir. Kullanım koşulları değiştirilebilir, bu değişiklikler **SİTE**'de yayınlandığı tarihten itibaren geçerli olacaktır.</p>
                    </div>

                    <div class="bg-white p-5 border border-gray-200 rounded-lg">
                        <p><strong>3.2 (Hizmet Kapsamı)</strong> **PHD AKADEMİ**, sunacağı hizmetlerin (video dersler, quizler, koçluk vb.) kapsamını ve niteliğini belirlemekte tamamen serbest olup, değişiklikleri **SİTE**'de yayınlamasıyla yürürlüğe koymuş addedilir.</p>
                    </div>

                    <div class="bg-white p-5 border border-gray-200 rounded-lg">
                        <p><strong>3.3 (Dürüst Kullanım)</strong> Tüm **ÜYELER**, **SİTE**'nin işleyişini manipüle edecek davranışlarda bulunmamayı, **PHD AKADEMİ**'nin zararına yol açacak aldatıcı, hileli veya yanıltıcı işlemler yapmamayı kabul ve taahhüt eder.</p>
                    </div>

                    <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-5 rounded-lg">
                        <p class="font-bold">3.7 (Sözleşmeye Aykırılık)</p>
                        <p class="text-sm mt-2">Aşağıdaki işlemler sözleşmeye açıkça aykırılık teşkil eder:</p>
                        <ul class="list-disc list-inside mt-2 ml-4 space-y-1 text-sm">
                            <li>Üçüncü kişilere ait fikri ve/veya sınai mülkiyet haklarının ihlali.</li>
                            <li>Üyelikten men edildiğiniz halde **PHD AKADEMİ** hizmetlerinin kullanılması.</li>
                            <li>Aldatıcı, yanıltıcı, eksik, yanlış içerik yerleştirilmesi.</li>
                            <li>Kullanıcı profili değerlendirme sistemini bozmaya yönelik davranışlar dahil, **SİTE** altyapısına zarar verilmesi.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section class="mb-10">
                <h3 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">4.</span> ÜYE'NİN ÖZEL YÜKÜMLÜLÜKLERİ (KULLANIM & GÜVENLİK)
                </h3>
                
                <div class="space-y-6 text-gray-700 leading-relaxed text-base">

                    <div class="bg-white p-5 border border-gray-200 rounded-lg">
                        <p><strong>4.1 (Bilgilerin Doğruluğu)</strong> **ÜYE**, üye olurken verdiği kişisel ve diğer sair bilgilerin doğru, güncel ve hukuka uygun olduğunu; bu bilgilerin gerçeğe aykırılığı nedeniyle **PHD AKADEMİ**'nin uğrayacağı tüm zararları tazmin edeceğini kabul eder.</p>
                    </div>

                    <div class="bg-yellow-50 p-5 border border-yellow-500 rounded-lg">
                        <p><strong>4.2 (Şifre ve Hesap Güvenliği)</strong> **ÜYE**, kendisine verilmiş olan şifreyi başka kişi ya da kuruluşlara veremez, kullanma hakkı bizzat kendisine aittir. Bu sebeple doğabilecek tüm sorumluluk **ÜYE**'ye aittir.</p>
                    </div>

                    <div class="bg-red-50 p-5 border border-red-500 rounded-lg">
                        <p><strong>4.3 (Devir Yasağı & Cihaz Limiti)</strong> **ÜYE**, işbu sözleşmeyi veya haklarını kısmen veya tamamen (aile üyesi dahil) üçüncü bir kişiye devredemez veya kullanıma açamaz.</p>
                        <p class="mt-2 text-sm">**PHD AKADEMİ**, hesaba en fazla **3 (üç) cihaz** tanıtılabilme hakkı tanır. Çoklu kullanımların tespiti halinde **PHD AKADEMİ**'nin hesabı **bildirimsiz kapatma, iade yapmama ve hukuki yollara başvurma** hakkı saklıdır.</p>
                    </div>

                    <div class="bg-white p-5 border border-gray-200 rounded-lg">
                        <p><strong>4.4 (Telif Hakkı İhlali)</strong> **ÜYE**, **SİTE** içeriğini (video klipler, quizler, koçluk materyalleri) kopyalamayacağını, çoğaltmayacağını, dağıtmayacağını, işlemeyeceğini, yeniden satmayacağını ve **PHD AKADEMİ** ile rekabete girmeyeceğini taahhüt eder. İhlal halinde **tazminat hakkı** saklıdır.</p>
                    </div>

                    <div class="bg-white p-5 border border-gray-200 rounded-lg">
                        <p><strong>4.5 (Zarar Verici Davranışlar)</strong> **ÜYE**, kamu düzenini bozucu, genel ahlaka aykırı, başkalarını rahatsız edici şekilde kullanamaz. Ayrıca spam, virüs, truva atı vb. zorlaştırıcı faaliyetlerde bulunamaz. Aksi takdirde tüm hukuki ve cezai yükümlülükler kendisine aittir.</p>
                    </div>

                    <div class="bg-white p-5 border border-gray-200 rounded-lg">
                        <p><strong>4.6 (Kayıt Dersler)</strong> **ÜYE**, kayıt derslerin dersin yapıldığı saatten itibaren **24 saatte yükleneceği** bilgisine sahiptir. Hiçbir sebeple online ders tekrarı yapılmaz/ders süresi uzatılmaz.</p>
                    </div>

                    <div class="bg-white p-5 border border-gray-200 rounded-lg">
                        <p><strong>4.7 (Kişisel Veriler)</strong> **ÜYE**, kişisel ve alışveriş bilgilerinin ürün ve hizmet tanıtımları, reklamlar, kampanyalar, anketler gibi amaçlarla **PHD AKADEMİ** tarafından kullanılmasına ve arşivlenmesine izin verdiğini beyan ve kabul eder.</p>
                    </div>
                </div>
            </section>
            
            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">5.</span> SÖZLEŞMENİN DEVRİ
                </h2>
                <div class="text-gray-700 leading-relaxed text-base">
                    <p>**PHD AKADEMİ**, bu sözleşmeyi bildirimsiz olarak istediği zaman kısmen veya bütünüyle devredebilir. Ancak **ÜYE**, bu sözleşmeyi veya herhangi bir kısmını başka bir tarafa devredemez.</p>
                </div>
            </section>

            <section class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-red-500 pb-2 flex items-center">
                    <span class="text-red-600 mr-2">6.</span> SÖZLEŞMENİN FESHİ
                </h2>
                <div class="text-gray-700 leading-relaxed text-base">
                    <p>İşbu sözleşme **ÜYE**'nin üyeliğini iptal etmesi veya **PHD AKADEMİ** tarafından üyeliğinin iptal edilmesine kadar yürürlükte kalacaktır.</p>
                    <p class="mt-2">**PHD AKADEMİ**, **ÜYE**'nin sözleşmenin herhangi bir hükmünü ihlal etmesi durumunda **ÜYE**'nin üyeliğini iptal ederek sözleşmeyi tek taraflı olarak feshedebilecektir. **PHD AKADEMİ**, bu durumda **ÜYE**'ye ait dosya ve bilgileri silme hakkını saklı tutar.</p>
                </div>
            </section>
            
            <section class="mb-16">
                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b border-indigo-500 pb-2 flex items-center">
                    <span class="text-indigo-600 mr-2">7.</span> İHTİLAFLARIN HALLİ
                </h2>
                <div class="text-gray-700 leading-relaxed text-base">
                    <p>İşbu Sözleşme'den kaynaklanacak ihtilaflar Türk Hukuku'na tabidir. Yetkili mahkemeler ve icra daireleri **Eskişehir Mahkemeleri ve İcra Daireleri**'dir. **PHD AKADEMİ**'nin, **ÜYE**'nin bulunduğu ülkede dava açma hakkı saklıdır.</p>
                    <p class="mt-4 font-bold">Taraflar, **PHD AKADEMİ**'ye ait tüm bilgisayar kayıtlarının tek ve münhasır delil olacağını kabul eder.</p>
                </div>
            </section>

            <section class="pt-8 border-t border-gray-300">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <span class="text-indigo-600 mr-2">8.</span> SON HÜKÜMLER
                </h2>
                
                <p class="text-gray-700 leading-relaxed mb-6 text-base">Üyenin, üyelik kaydı yapması; üyelik sözleşmesinde yer alan tüm maddeleri okuduğu ve bu maddeleri kabul ettiği anlamına gelir. Sözleşme, üyenin üye olması anında akdedilmiş ve karşılıklı olarak yürürlüğe girmiştir.</p>

                <div class="grid md:grid-cols-2 gap-12 pt-8 mt-4 text-center border-t border-gray-300">
                    
                    <div class="p-4">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">PHD AKADEMİ (SİTE)</h3>
                        <p class="text-gray-700 text-lg">PHD AKADEMİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ</p>
                        <p class="text-sm text-gray-500 mt-2">Tarih: <span class="font-medium text-gray-600">**{{ date('d.m.Y') }}**</span></p>
                        <div class="mt-4 border-t border-gray-400 w-3/4 mx-auto pt-1">
                            <p class="text-xs text-gray-500">Kaşe / İmza</p>
                        </div>
                    </div>
                    
                    <div class="p-4">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">ÜYE (Kullanıcı)</h3>
                        <p class="text-gray-700 text-lg">[full_name]</p>
                        <p class="text-sm text-gray-500 mt-2">Tarih: <span class="font-medium text-gray-600">**{{ date('d.m.Y') }}**</span></p>
                        <div class="mt-4 border-t border-gray-400 w-3/4 mx-auto pt-1">
                            <p class="text-xs text-gray-500">Okudum / Kabul Ettim</p>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </div>
</div>
@endsection