@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Hero Section -->
            <div class="grid md:grid-cols-2 gap-12 items-center mb-16 animate-fade-in">
                <!-- Sol Taraf - Metin İçeriği -->
                <div>
                    <h1
                        class="text-7xl md:text-8xl font-alfa font-black text-[color:var(--color-foreground)] mb-6 text-balance leading-tight -rotate-3">
                        Akademik Başarının
                        <span class="block text-blue-600 relative inline-block">
                            Dijital Partneri
                            <svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 400 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M 10 10 Q 100 8, 200 11 T 390 10" stroke="#3b82f6" stroke-width="4" fill="none"
                                    stroke-linecap="round" opacity="0.4" />
                            </svg>
                        </span>
                    </h1>
                    <div class="space-y-4 mb-8">
                        <p
                            class="text-xl text-[color:var(--color-foreground)] flex items-center hover:-translate-y-1 transition-all duration-300 cursor-default group">
                            <span
                                class="w-10 h-10 flex items-center justify-center mr-4 flex-shrink-0 group-hover:scale-110 transition-transform">
                                <i class="fas fa-graduation-cap text-blue-600 text-2xl"></i>
                            </span>
                            <span class="font-medium">Akademik sınavlar için profesyonel koçluk</span>
                        </p>
                        <p
                            class="text-xl text-[color:var(--color-foreground)] flex items-center hover:-translate-y-1 transition-all duration-300 cursor-default group">
                            <span
                                class="w-10 h-10 flex items-center justify-center mr-4 flex-shrink-0 group-hover:scale-110 transition-transform">
                                <i class="fas fa-user-tie text-red-500 text-2xl"></i>
                            </span>
                            <span class="font-medium">Uzman öğretmenlerden kişiselleştirilmiş eğitim</span>
                        </p>
                        <p
                            class="text-xl text-[color:var(--color-foreground)] flex items-center hover:-translate-y-1 transition-all duration-300 cursor-default group">
                            <span
                                class="w-10 h-10 flex items-center justify-center mr-4 flex-shrink-0 group-hover:scale-110 transition-transform">
                                <i class="fas fa-laptop text-amber-500 text-2xl"></i>
                            </span>
                            <span class="font-medium">Her yerden erişilebilir esnek öğrenme sistemi</span>
                        </p>
                        <p
                            class="text-xl text-[color:var(--color-foreground)] flex items-center hover:-translate-y-1 transition-all duration-300 cursor-default group">
                            <span
                                class="w-10 h-10 flex items-center justify-center mr-4 flex-shrink-0 group-hover:scale-110 transition-transform">
                                <i class="fas fa-mobile-alt text-blue-500 text-2xl"></i>
                            </span>
                            <span class="font-medium">Kelibu, Self English ve Phd Akademi uygulamalarıyla desteklenen
                                öğrenme</span>
                        </p>
                    </div>

                    <!-- CTA Button -->
                    <button
                        class="bg-red-500 text-white px-8 py-4 rounded-xl font-semibold text-lg hover:bg-red-600 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        Ücretsiz Bilgi Al!
                    </button>
                </div>

                <!-- Sağ Taraf - Görsel -->
                <div class="relative animate-fade-in flex justify-center" style="animation-delay: 0.2s;">
                    <div class="relative max-w-xs">
                        <img src="{{ asset('images/ss.png') }}" alt="Platform Screenshot"
                            class="w-full h-auto rounded-xl shadow-xl">

                        <!-- Stats Bar -->
                        <div class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 w-full max-w-md">
                            <div
                                class="bg-[color:var(--color-muted)] rounded-2xl px-8 py-4 shadow-xl flex items-center justify-between text-sm font-semibold border-2 border-blue-500/30">
                                <div class="flex items-center gap-3">
                                    <i class="fab fa-google-play text-green-500 text-2xl"></i>
                                    <i class="fab fa-app-store-ios text-blue-500 text-2xl"></i>
                                    <i class="fas fa-globe text-purple-500 text-2xl"></i>
                                </div>

                                <div class="flex items-center space-x-3">

                                    <div>
                                        <div class="text-xl font-bold text-[color:var(--color-foreground)]">4.9</div>
                                        <div class="flex text-amber-500 text-xs space-x-0.5">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <div class="text-xl font-bold text-red-500">10B</div>
                                    <div class="text-xs text-[color:var(--color-muted-foreground)]">KULLANICI</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Feature Cards -->
            <div class="grid md:grid-cols-4 gap-8 mb-16">
                <div class="card animate-fade-in" style="animation-delay: 0.1s;">
                    <div class="text-center">
                        <div
                            class="w-12 h-12 bg-[color:var(--color-primary)] rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-[color:var(--color-primary-foreground)]" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-[color:var(--color-foreground)] mb-2">
                            Akademik Odaklı Müfredat
                        </h3>
                        <p class="text-[color:var(--color-muted-foreground)]">
                            YDS, TOEFL, IELTS ve YÖKDİL sınavlarına özel hazırlanmış içerikler.
                        </p>
                    </div>
                </div>

                <div class="card animate-fade-in" style="animation-delay: 0.2s;">
                    <div class="text-center">
                        <div
                            class="w-12 h-12 bg-[color:var(--color-primary)] rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-[color:var(--color-primary-foreground)]" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-[color:var(--color-foreground)] mb-2">
                            Canlı Video Dersler
                        </h3>
                        <p class="text-[color:var(--color-muted-foreground)]">
                            Uzman eğitmenlerle interaktif dersler ve anlık soru-cevap imkanı.
                        </p>
                    </div>
                </div>

                <div class="card animate-fade-in" style="animation-delay: 0.3s;">
                    <div class="text-center">
                        <div
                            class="w-12 h-12 bg-[color:var(--color-primary)] rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-[color:var(--color-primary-foreground)]" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-[color:var(--color-foreground)] mb-2">
                            Kişiselleştirilmiş Öğrenme Planı
                        </h3>
                        <p class="text-[color:var(--color-muted-foreground)]">
                            Seviyenize ve hedeflerinize özel hazırlanan bireysel çalışma programı ile en etkili şekilde
                            ilerleyin.
                        </p>
                    </div>
                </div>

                <div class="card animate-fade-in" style="animation-delay: 0.4s;">
                    <div class="text-center">
                        <div
                            class="w-12 h-12 bg-[color:var(--color-primary)] rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-[color:var(--color-primary-foreground)]" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-[color:var(--color-foreground)] mb-2">
                            Özel Öğrenme Araçları
                        </h3>
                        <p class="text-[color:var(--color-muted-foreground)]">
                            Kelibu, Self English ve Grammar uygulamaları eğitim sürecinizde aktif olarak kullanılır.
                        </p>
                    </div>
                </div>
            </div>
            <!-- YÖKDİL ACCORDION COURSES -->
            <div class="py-12 bg-gray-50Retry">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                    <div class="text-center mb-12">
                        <h2 class="text-4xl font-bold text-gray-900 mb-4">Hazırlık Kursları</h2>
                        <p class="text-xl text-gray-600">YDS ve YÖKDİL'e eksiksiz hazırlıyan aşamalarımız.</p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8 items-start">

                        <!-- Sol Taraf - Dinamik Görsel Kart -->
                        <div class="sticky top-8">
                            <!-- Level 1 Card -->
                            <div id="card-level1"
                                class="course-card rounded-3xl p-12 shadow-2xl relative overflow-hidden transition-all duration-500"
                                style="background-image: url('{{ asset('images/level1cover.png') }}'); background-size: cover; background-position: center; min-height: 500px;">
                                <div class="absolute inset-0 bg-black/20"></div>

                                <div class="relative z-10">
                                    <h1 class="text-6xl font-black text-white mb-4 leading-tight drop-shadow-lg">LEVEL 1
                                    </h1>

                                </div>
                            </div>

                            <!-- Level 2 Card (hidden by default) -->
                            <div id="card-level2"
                                class="course-card hidden rounded-3xl p-12 shadow-2xl relative overflow-hidden transition-all duration-500"
                                style="background-image: url('{{ asset('images/level2cover.png') }}'); background-size: cover; background-position: center; min-height: 500px;">
                                <div class="absolute inset-0 bg-black/20"></div>

                                <div class="relative z-10">
                                    <h1 class="text-6xl font-black text-white mb-4 leading-tight drop-shadow-lg">LEVEL 2
                                    </h1>
                                </div>
                            </div>

                            <!-- Level 3 Card (hidden by default) -->
                            <div id="card-level3"
                                class="course-card hidden rounded-3xl p-12 shadow-2xl relative overflow-hidden transition-all duration-500"
                                style="background-image: url('{{ asset('images/level3cover.png') }}'); background-size: cover; background-position: center; min-height: 500px;">
                                <div class="absolute inset-0 bg-black/20"></div>

                                <div class="relative z-10">

                                    <h1 class="text-6xl font-black text-white mb-4 leading-tight drop-shadow-lg">LEVEL 3
                                    </h1>


                                </div>
                            </div>

                            <!-- Sağlık Card (hidden by default) -->
                            <div id="card-saglik"
                                class="course-card hidden rounded-3xl p-12 shadow-2xl relative overflow-hidden transition-all duration-500"
                                style="background-image: url('{{ asset('images/saglik0cover.png') }}'); background-size: cover; background-position: center; min-height: 500px;">
                                <div class="absolute inset-0 bg-black/20"></div>

                                <div class="relative z-10">

                                    <h1 class="text-6xl font-black text-white mb-4 leading-tight drop-shadow-lg">SAĞLIK 0
                                    </h1>
                                </div>
                            </div>

                            <!-- Fen Card (hidden by default) -->
                            <div id="card-fen"
                                class="course-card hidden rounded-3xl p-12 shadow-2xl relative overflow-hidden transition-all duration-500"
                                style="background-image: url('{{ asset('images/saglik1cover.png') }}'); background-size: cover; background-position: center; min-height: 500px;">
                                <div class="absolute inset-0 bg-black/20"></div>

                                <div class="relative z-10">

                                    <h1 class="text-6xl font-black text-white mb-4 leading-tight drop-shadow-lg">SAĞLIK 1
                                    </h1>

                                </div>
                            </div>

                            <!-- Sosyal Card (hidden by default) -->
                            <div id="card-sosyal"
                                class="course-card hidden rounded-3xl p-12 shadow-2xl relative overflow-hidden transition-all duration-500"
                                style="background-image: url('{{ asset('images/sosyalcover.png') }}'); background-size: cover; background-position: center; min-height: 500px;">
                                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/30 to-purple-500/30"></div>

                                <div class="relative z-10">

                                    <h1 class="text-6xl font-black text-white mb-4 leading-tight drop-shadow-lg">SOSYAL
                                    </h1>
                                    <p class="text-2xl font-bold text-white mb-8 drop-shadow-lg">"Kapsamlı Eğitim!"</p>

                                    <div class="flex items-end justify-between mb-12">
                                        <div class="relative w-32 h-32"></div>
                                        <div class="text-right">
                                            <div class="text-5xl font-black text-white mb-1 drop-shadow-lg">2026</div>
                                            <div
                                                class="text-sm font-semibold text-white uppercase tracking-wider drop-shadow-lg">
                                                İLKBAHAR</div>
                                        </div>
                                    </div>

                                    <div class="bg-white/90 backdrop-blur-sm rounded-2xl p-6 shadow-lg">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-3xl font-black text-indigo-500 mb-1">Sosyal</div>
                                                <div class="text-sm text-gray-600 font-medium">Bilimler</div>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-2xl font-bold text-gray-900">Akademik</div>
                                                <div class="text-xs text-gray-500">Terminoloji</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sağ Taraf - Accordion Listesi -->
                        <div class="space-y-4">

                            <!-- Level 1 -->
                            <div class="bg-white rounded-2xl shadow-lg transition-all duration-300">
                                <button onclick="toggleAccordion('level1')" class="w-full p-6 text-left">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">

                                            <h3 class="text-2xl font-bold text-gray-900">Level 1</h3>
                                        </div>
                                        <div class="w-10 h-10 flex items-center justify-center rounded-lg transition-all accordion-icon bg-slate-200 text-slate-600 hover:bg-slate-300"
                                            data-accordion="level1">
                                            <svg class="w-5 h-5 transform transition-transform" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                    d="M12 4v16m8-8H4" />
                                            </svg>
                                        </div>
                                    </div>
                                </button>
                                <div id="content-level1"
                                    class="accordion-content max-h-0 overflow-hidden transition-all duration-300">
                                    <div class="px-6 pb-6 space-y-5">

                                        <!-- Açıklama -->
                                        <div class="bg-white rounded-lg p-5 border border-slate-200">
                                            <p class="text-slate-700 text-sm leading-relaxed">
                                                <span class="font-semibold text-slate-900">Phd Akademi Level 1</span>,
                                                İngilizceyi sıfırdan ve en kısa yoldan öğrenmek isteyenler için hazırlanmış
                                                kapsamlı bir başlangıç setidir.
                                            </p>
                                            <p class="text-slate-600 text-sm leading-relaxed mt-3">
                                                Kitap, günlük hayata yakın basit metinler içinde <span
                                                    class="font-medium text-slate-900">1650 temel kelimeyi</span> bağlam
                                                içinde öğretir.
                                                <a href="https://www.phdakademi.com"
                                                    class="text-slate-900 hover:text-slate-700 underline font-medium">www.phdakademi.com</a>
                                                üzerinden izlenebilen videolarla zor gramer konuları bile sade ve anlaşılır
                                                biçimde anlatılır.
                                            </p>
                                            <p class="text-slate-600 text-sm leading-relaxed mt-3">
                                                Kelime tekrarları için ayrı bir ek kitap ve <span
                                                    class="font-medium text-slate-900">Kelibu uygulaması</span> üzerinden
                                                dijital alıştırmalar sunulur.
                                                Böylece öğrenciler hem kelime hem okuma becerilerini hızla geliştirir.
                                            </p>
                                        </div>

                                        <!-- Hedef Kitle -->
                                        <div class="bg-slate-50 rounded-lg p-5 border border-slate-200">
                                            <div class="flex items-start gap-3">
                                                <div
                                                    class="w-8 h-8 bg-slate-700 rounded-md flex items-center justify-center flex-shrink-0 mt-0.5">
                                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </div>
                                                <div class="flex-1">
                                                    <h4 class="font-semibold text-slate-900 mb-2.5">Bu Seviye İçin İdeal:
                                                    </h4>
                                                    <ul class="space-y-2 text-sm text-slate-600">
                                                        <li class="flex items-start gap-2">
                                                            <span class="text-slate-400 mt-1">•</span>
                                                            <span>Akademik İngilizceye geçiş yapmak isteyenler</span>
                                                        </li>
                                                        <li class="flex items-start gap-2">
                                                            <span class="text-slate-400 mt-1">•</span>
                                                            <span>YDS, YÖKDİL, TIPDİL, YDT sınavlarına hazırlananlar</span>
                                                        </li>
                                                        <li class="flex items-start gap-2">
                                                            <span class="text-slate-400 mt-1">•</span>
                                                            <span>Konuşma ve yazma becerilerini geliştirmek
                                                                isteyenler</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Butonlar -->
                                        <div class="flex flex-col sm:flex-row gap-3">
                                            <button
                                                class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-medium py-3 px-5 rounded-lg transition-colors flex items-center justify-center gap-2">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" />
                                                </svg>
                                                <span>Tanıtım Videosu İzle</span>
                                            </button>
                                            <button
                                                class="flex-1 sm:flex-none bg-white hover:bg-slate-50 text-slate-900 font-medium py-3 px-5 rounded-lg border-2 border-slate-900 transition-colors flex items-center justify-center gap-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                                <span>Kaynağı İncele</span>
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- Level 2 -->
                            <div class="bg-white rounded-2xl shadow-lg transition-all duration-300">
                                <button onclick="toggleAccordion('level2')" class="w-full p-6 text-left">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">

                                            <h3 class="text-2xl font-bold text-gray-900">Level 2</h3>
                                        </div>
                                        <div class="w-10 h-10 flex items-center justify-center rounded-lg transition-all accordion-icon bg-slate-200 text-slate-600 hover:bg-slate-300"
                                            data-accordion="level2">
                                            <svg class="w-5 h-5 transform transition-transform" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                    d="M12 4v16m8-8H4" />
                                            </svg>
                                        </div>
                                    </div>
                                </button>
                                <div id="content-level2"
                                    class="accordion-content max-h-0 overflow-hidden transition-all duration-300">
                                    <div class="px-6 pb-6 space-y-5">

                                        <!-- Öne Çıkan Özellikler -->

                                        <!-- Açıklama -->
                                        <div class="bg-white rounded-lg p-5 border border-slate-200">
                                            <p class="text-slate-700 text-sm leading-relaxed">
                                                <span class="font-semibold text-slate-900">Phd Akademi Level 2</span>,
                                                Level 1'de edindiğin temel grameri ve 1650 kelimelik kelime bilgisini
                                                pekiştirirken, yeni kelimeler ve daha gelişmiş cümle yapılarıyla seni bir
                                                üst seviyeye taşır.
                                            </p>
                                            <p class="text-slate-600 text-sm leading-relaxed mt-3">
                                                Kitapta yer alan metinleri çalışırken <a href="https://www.phdakademi.com"
                                                    class="text-slate-900 hover:text-slate-700 underline font-medium">www.phdakademi.com</a>
                                                üzerinden Veysel Hoca'nın videolu derslerini, çeviri anlatımlarını ve
                                                kontrol videolarını izleyebilirsin. Her beş parçada bir hazırlanan bağlam
                                                temelli testlerle gramerini ve test çözme becerini güçlendirirsin.
                                            </p>
                                            <p class="text-slate-600 text-sm leading-relaxed mt-3">
                                                <span class="font-medium text-slate-900">Kelibu uygulaması</span> ile
                                                günlük tekrarlar yapabilir, Phd Akademi'nin yol haritasını izleyerek hangi
                                                konularda ilerlediğini görebilirsin.
                                            </p>
                                        </div>
                                        <div class="flex flex-col sm:flex-row gap-3">
                                            <button
                                                class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-medium py-3 px-5 rounded-lg transition-colors flex items-center justify-center gap-2">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" />
                                                </svg>
                                                <span>Tanıtım Videosu İzle</span>
                                            </button>
                                            <button
                                                class="flex-1 sm:flex-none bg-white hover:bg-slate-50 text-slate-900 font-medium py-3 px-5 rounded-lg border-2 border-slate-900 transition-colors flex items-center justify-center gap-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                                <span>Kaynağı İncele</span>
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- Level 3 -->
                            <div class="bg-white rounded-2xl shadow-lg transition-all duration-300">
                                <button onclick="toggleAccordion('level3')" class="w-full p-6 text-left">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">

                                            <h3 class="text-2xl font-bold text-gray-900">Level 3</h3>
                                        </div>
                                        <div class="w-10 h-10 flex items-center justify-center rounded-lg transition-all accordion-icon bg-slate-200 text-slate-600 hover:bg-slate-300"
                                            data-accordion="level3">
                                            <svg class="w-5 h-5 transform transition-transform" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                    d="M12 4v16m8-8H4" />
                                            </svg>
                                        </div>
                                    </div>
                                </button>
                                <div id="content-level3"
                                    class="accordion-content max-h-0 overflow-hidden transition-all duration-300">
                                    <div class="px-6 pb-6 space-y-5">



                                        <!-- Açıklama -->
                                        <div class="bg-white rounded-lg p-5 border border-slate-200">
                                            <p class="text-slate-700 text-sm leading-relaxed">
                                                <span class="font-semibold text-slate-900">Phd Akademi Level 3</span>,
                                                sosyal, sağlık ve fen alanlarında yer alan akademik kelimeleri ve metinleri
                                                öğretmek için hazırlanmıştır. Level 1 ve 2 temellerini tamamlayanlar için
                                                akademik düzeye geçiş aşamasıdır.
                                            </p>
                                            <p class="text-slate-600 text-sm leading-relaxed mt-3">
                                                Hangi alanda akademik okuma yapmak istersen iste, burada o alana geçişte
                                                ihtiyacın olacak temel akademik kelimeleri bulacaksın. Tüm metinlerin
                                                ayrıntılı çözümlemeleri <a href="https://www.phdakademi.com"
                                                    class="text-slate-900 hover:text-slate-700 underline font-medium">www.phdakademi.com</a>
                                                üzerinden Veysel Hoca anlatımıyla izlenebilir.
                                            </p>
                                            <p class="text-slate-600 text-sm leading-relaxed mt-3">
                                                Metinlerin <span class="font-medium text-slate-900">dinleme
                                                    kayıtlarını</span> takip ederek akademik dinleme becerini
                                                geliştirebilir, <span class="font-medium text-slate-900">Kelibu
                                                    uygulaması</span> ile kelime tekrarları yapabilirsin.
                                            </p>
                                        </div>
                                        <div class="flex flex-col sm:flex-row gap-3">
                                            <button
                                                class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-medium py-3 px-5 rounded-lg transition-colors flex items-center justify-center gap-2">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" />
                                                </svg>
                                                <span>Tanıtım Videosu İzle</span>
                                            </button>
                                            <button
                                                class="flex-1 sm:flex-none bg-white hover:bg-slate-50 text-slate-900 font-medium py-3 px-5 rounded-lg border-2 border-slate-900 transition-colors flex items-center justify-center gap-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                                <span>Kaynağı İncele</span>
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- Sağlık Bilimleri -->
                            <div class="bg-white rounded-2xl shadow-lg transition-all duration-300">
                                <button onclick="toggleAccordion('saglik')" class="w-full p-6 text-left">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">

                                            <h3 class="text-2xl font-bold text-gray-900">Sağlık Bilimleri 0</h3>
                                        </div>
                                        <div class="w-10 h-10 flex items-center justify-center rounded-lg transition-all accordion-icon bg-slate-200 text-slate-600 hover:bg-slate-300"
                                            data-accordion="saglik">
                                            <svg class="w-5 h-5 transform transition-transform" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                    d="M12 4v16m8-8H4" />
                                            </svg>
                                        </div>
                                    </div>
                                </button>
                                <div id="content-saglik"
                                    class="accordion-content max-h-0 overflow-hidden transition-all duration-300">
                                    <div class="px-6 pb-6 space-y-5">

                                        <!-- Öne Çıkan Özellikler -->

                                        <!-- Açıklama -->
                                        <div class="bg-white rounded-lg p-5 border border-slate-200">
                                            <p class="text-slate-700 text-sm leading-relaxed">
                                                <span class="font-semibold text-slate-900">Phd Akademi Sağlık 0</span>, tıp
                                                ve sağlık bilimleri alanında İngilizce öğrenmeye başlayanlar için
                                                hazırlanmış bir temel kaynaktır.
                                            </p>
                                            <p class="text-slate-600 text-sm leading-relaxed mt-3">
                                                Bu kaynak, genel İngilizceye aşina olmayan veya çok düşük seviyedeki
                                                öğrencilerin tıp İngilizcesine ilk adımlarını atması için tasarlanmıştır.
                                                Metinler basit, anlaşılır ve temel sağlık konularına yöneliktir.
                                            </p>
                                            <p class="text-slate-600 text-sm leading-relaxed mt-3">
                                                <a href="https://www.phdakademi.com"
                                                    class="text-slate-900 hover:text-slate-700 underline font-medium">www.phdakademi.com</a>
                                                üzerinden izleyebileceğin video anlatımlarla kelimeleri ve yapıları daha iyi
                                                kavrayabilir, <span class="font-medium text-slate-900">Kelibu
                                                    uygulaması</span> ile günlük tekrarlarla kelime bilgini
                                                pekiştirebilirsin.
                                            </p>
                                        </div>
                                        <div class="flex flex-col sm:flex-row gap-3">
                                            <button
                                                class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-medium py-3 px-5 rounded-lg transition-colors flex items-center justify-center gap-2">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" />
                                                </svg>
                                                <span>Tanıtım Videosu İzle</span>
                                            </button>
                                            <button
                                                class="flex-1 sm:flex-none bg-white hover:bg-slate-50 text-slate-900 font-medium py-3 px-5 rounded-lg border-2 border-slate-900 transition-colors flex items-center justify-center gap-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                                <span>Kaynağı İncele</span>
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- Fen Bilimleri -->
                            <div class="bg-white rounded-2xl shadow-lg transition-all duration-300">
                                <button onclick="toggleAccordion('fen')" class="w-full p-6 text-left">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">

                                            <h3 class="text-2xl font-bold text-gray-900">Sağlık Bilimleri 1</h3>
                                        </div>
                                        <div class="w-10 h-10 flex items-center justify-center rounded-lg transition-all accordion-icon bg-slate-200 text-slate-600 hover:bg-slate-300"
                                            data-accordion="fen">
                                            <svg class="w-5 h-5 transform transition-transform" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                    d="M12 4v16m8-8H4" />
                                            </svg>
                                        </div>
                                    </div>
                                </button>
                                <div id="content-fen"
                                    class="accordion-content max-h-0 overflow-hidden transition-all duration-300">
                                    <div class="px-6 pb-6 space-y-5">

                                        <!-- Öne Çıkan Özellikler -->

                                        <!-- Açıklama -->
                                        <div class="bg-white rounded-lg p-5 border border-slate-200">
                                            <p class="text-slate-700 text-sm leading-relaxed">
                                                <span class="font-semibold text-slate-900">Phd Akademi Sağlık 1</span>, tıp
                                                İngilizcesinde temeli olanların akademik düzeye geçişini hedefleyen bir kurs
                                                ve kaynak sistemidir. Sağlık 0 aşamasını tamamlayan öğrenciler için
                                                tasarlanan bu seviye, YÖKDİL Sağlık ve TIPDİL sınavlarına hazırlıkta güçlü
                                                bir temel oluşturur.
                                            </p>
                                            <p class="text-slate-600 text-sm leading-relaxed mt-3">
                                                Bu seviyede metinler, sosyal, klinik ve bilimsel konulara dayanır; böylece
                                                öğrenciler hem tıbbi kelime dağarcığını genişletir hem de akademik okuma ve
                                                çeviri becerilerini geliştirir.
                                            </p>
                                            <p class="text-slate-600 text-sm leading-relaxed mt-3">
                                                Tüm parçaların ayrıntılı çeviri ve analiz videoları, <a
                                                    href="https://www.phdakademi.com"
                                                    class="text-slate-900 hover:text-slate-700 underline font-medium">www.phdakademi.com</a>
                                                adresinde Veysel Hoca anlatımıyla sunulur. <span
                                                    class="font-medium text-slate-900">Kelibu uygulaması</span> üzerinden
                                                günlük tekrarlar yapılabilir.
                                            </p>
                                        </div>
                                        <div class="flex flex-col sm:flex-row gap-3">
                                            <button
                                                class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-medium py-3 px-5 rounded-lg transition-colors flex items-center justify-center gap-2">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" />
                                                </svg>
                                                <span>Tanıtım Videosu İzle</span>
                                            </button>
                                            <button
                                                class="flex-1 sm:flex-none bg-white hover:bg-slate-50 text-slate-900 font-medium py-3 px-5 rounded-lg border-2 border-slate-900 transition-colors flex items-center justify-center gap-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                                <span>Kaynağı İncele</span>
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <script>
                let currentActive = 'level1';

                function toggleAccordion(id) {
                    const content = document.getElementById('content-' + id);
                    const icon = document.querySelector(`[data-accordion="${id}"]`);
                    const card = document.getElementById('card-' + id);

                    // Eğer zaten açıksa, kapat
                    if (currentActive === id) {
                        content.style.maxHeight = '0px';
                        icon.classList.remove('bg-slate-900', 'text-white');
                        icon.classList.add('bg-slate-200', 'text-slate-600');
                        icon.querySelector('svg').style.transform = 'rotate(0deg)';
                        currentActive = null;
                        return;
                    }

                    // Önceki açık olanı kapat
                    if (currentActive) {
                        const prevContent = document.getElementById('content-' + currentActive);
                        const prevIcon = document.querySelector(`[data-accordion="${currentActive}"]`);
                        prevContent.style.maxHeight = '0px';
                        prevIcon.classList.remove('bg-indigo-600', 'text-white');
                        prevIcon.classList.add('bg-gray-200', 'text-gray-700');
                        prevIcon.querySelector('svg').style.transform = 'rotate(0deg)';
                    }

                    // Yeni olanı aç
                    content.style.maxHeight = content.scrollHeight + 'px';
                    icon.classList.remove('bg-slate-200', 'text-slate-600');
                    icon.classList.add('bg-slate-900', 'text-white');
                    icon.querySelector('svg').style.transform = 'rotate(45deg)';

                    // Sol kartı değiştir
                    document.querySelectorAll('.course-card').forEach(c => c.classList.add('hidden'));
                    card.classList.remove('hidden');

                    currentActive = id;
                }

                // İlk açılışta Level 1'i aç
                document.addEventListener('DOMContentLoaded', function() {
                    const content = document.getElementById('content-level1');
                    const icon = document.querySelector('[data-accordion="level1"]');
                    const card = document.getElementById('card-level1');

                    // Level 1'i aç
                    content.style.maxHeight = content.scrollHeight + 'px';
                    icon.classList.remove('bg-slate-200', 'text-slate-600');
                    icon.classList.add('bg-slate-900', 'text-white');
                    icon.querySelector('svg').style.transform = 'rotate(45deg)';
                    card.classList.remove('hidden');

                    currentActive = 'level1';
                });
            </script>
            <!-- How It Works Section -->
            <div class="mb-16 animate-fade-in" style="animation-delay: 0.5s;">
                <h2 class="text-4xl font-bold text-center text-[color:var(--color-foreground)] mb-12">
                    PhD Akademi Nasıl Öğretir?
                </h2>

                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <!-- Sol Taraf - Ekran Görüntüleri -->
                    <div class="relative flex justify-center">
                        <div class="relative max-w-xs">
                            <div class="relative">
                                <img id="screen1" src="{{ asset('images/1.png') }}" alt="Adım 1"
                                    class="w-full h-auto rounded-xl shadow-2xl transition-opacity duration-500">
                                <img id="screen2" src="{{ asset('images/2.png') }}" alt="Adım 2"
                                    class="w-full h-auto rounded-xl shadow-2xl absolute top-0 left-0 opacity-0 transition-opacity duration-500">
                                <img id="screen3" src="{{ asset('images/3.png') }}" alt="Adım 3"
                                    class="w-full h-auto rounded-xl shadow-2xl absolute top-0 left-0 opacity-0 transition-opacity duration-500">
                            </div>
                        </div>
                    </div>

                    <!-- Sağ Taraf - Adımlar -->
                    <div class="space-y-8">
                        <div id="step1" class="cursor-pointer transition-all hover:translate-x-2 step-item"
                            onclick="showScreen(1)">
                            <div
                                class="flex items-start space-x-4 p-6 rounded-xl hover:bg-[color:var(--color-muted)] transition-all">
                                <div
                                    class="flex-shrink-0 w-12 h-12 bg-[color:var(--color-primary)] rounded-full flex items-center justify-center text-[color:var(--color-primary-foreground)] font-bold text-xl">
                                    01
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-[color:var(--color-foreground)] mb-2">
                                        Kayıt ve Danışmanlık
                                    </h3>
                                    <p class="text-[color:var(--color-muted-foreground)]">
                                        Kayıt olduktan sonra eğitmeniniz kısa sürede sizinle iletişime geçecek ve hedefinize
                                        uygun kişisel yol haritanızı belirleyecektir.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div id="step2" class="cursor-pointer transition-all hover:translate-x-2 step-item opacity-50"
                            onclick="showScreen(2)">
                            <div
                                class="flex items-start space-x-4 p-6 rounded-xl hover:bg-[color:var(--color-muted)] transition-all">
                                <div
                                    class="flex-shrink-0 w-12 h-12 bg-[color:var(--color-primary)] rounded-full flex items-center justify-center text-[color:var(--color-primary-foreground)] font-bold text-xl">
                                    02
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-[color:var(--color-foreground)] mb-2">
                                        Kişisel Ödev Planı
                                    </h3>
                                    <p class="text-[color:var(--color-muted-foreground)]">
                                        Seviyenize ve çalışma saatlerinize göre özel olarak hazırlanmış ödevlerinizi yapmaya
                                        başlayın ve ilerlemenizi takip edin.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div id="step3" class="cursor-pointer transition-all hover:translate-x-2 step-item opacity-50"
                            onclick="showScreen(3)">
                            <div
                                class="flex items-start space-x-4 p-6 rounded-xl hover:bg-[color:var(--color-muted)] transition-all">
                                <div
                                    class="flex-shrink-0 w-12 h-12 bg-[color:var(--color-primary)] rounded-full flex items-center justify-center text-[color:var(--color-primary-foreground)] font-bold text-xl">
                                    03
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-[color:var(--color-foreground)] mb-2">
                                        Uzman Kaynaklarla Öğrenme
                                    </h3>
                                    <p class="text-[color:var(--color-muted-foreground)]">
                                        Uzmanlar tarafından hazırlanmış özel kaynakları takip edin ve danışmanınızın
                                        rehberliğinde seviyenize uygun video dersleri izleyin.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div id="step4" class="cursor-pointer transition-all hover:translate-x-2 step-item opacity-50"
                            onclick="showScreen(1)">
                            <div
                                class="flex items-start space-x-4 p-6 rounded-xl hover:bg-[color:var(--color-muted)] transition-all">
                                <div
                                    class="flex-shrink-0 w-12 h-12 bg-[color:var(--color-primary)] rounded-full flex items-center justify-center text-[color:var(--color-primary-foreground)] font-bold text-xl">
                                    04
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-[color:var(--color-foreground)] mb-2">
                                        Sürekli İletişim ve Takip
                                    </h3>
                                    <p class="text-[color:var(--color-muted-foreground)]">
                                        Eğitmeninizle düzenli iletişim halinde kalın, sorularınızı anında çözün ve günlük
                                        ilerleme raporunuzu paylaşın. Unutmayın ki başarı düzenli çalışmada gizli -
                                        eğitmeniniz sizin için en iyisini istediği için takibinizi yakından yapacaktır.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                function showScreen(screenNumber) {
                    document.getElementById('screen1').style.opacity = '0';
                    document.getElementById('screen2').style.opacity = '0';
                    document.getElementById('screen3').style.opacity = '0';

                    document.querySelectorAll('.step-item').forEach(step => {
                        step.classList.add('opacity-50');
                    });

                    document.getElementById('step' + screenNumber).classList.remove('opacity-50');

                    setTimeout(() => {
                        document.getElementById('screen' + screenNumber).style.opacity = '1';
                    }, 50);
                }

                window.addEventListener('load', () => {
                    showScreen(1);
                });
            </script>

            <!-- Kelibu Promotion Section -->
            <div class="mb-16 animate-fade-in bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl overflow-hidden"
                style="animation-delay: 0.6s;">
                <div class="grid md:grid-cols-2 gap-12 items-center p-8 md:p-20 min-h-[500px] md:min-h-[700px]">
                    <div class="text-white">
                        <h2 class="text-xl md:text-2xl font-bold mb-6 md:mb-8 leading-tight">
                            Kelibu ile kelime öğrenme desteği
                        </h2>
                        <p class="text-xl md:text-3xl text-slate-300 mb-8 md:mb-10">
                            Üstelik şimdi kayıt olanlara 2 ay boyunca ücretsiz!
                        </p>
                        <button
                            class="bg-yellow-400 text-slate-900 px-8 py-4 md:px-12 md:py-6 rounded-xl font-semibold text-lg md:text-2xl hover:bg-yellow-300 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            Kayıt Ol
                        </button>

                        <div class="mt-10 md:mt-16">
                            <img src="{{ asset('images/kelibulogo.png') }}" alt="Kelibu Logo"
                                class="h-12 md:h-20 opacity-80">
                        </div>
                    </div>

                    <div class="relative flex justify-center items-center h-64 md:h-full mt-8 md:mt-0">
                        <div class="relative z-10 w-full">
                            <img src="{{ asset('images/mb.png') }}" alt="MacBook"
                                class="w-full max-w-sm md:max-w-4xl mx-auto">
                        </div>

                        <div class="absolute z-20 -left-4 md:-left-16 lg:-left-24 bottom-0 md:bottom-12 transform">
                            <img src="{{ asset('images/kelibu.png') }}" alt="Kelibu App"
                                class="w-24 md:w-64 lg:w-72 drop-shadow-2xl">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Services Section -->
            <div class="mb-16 animate-fade-in" style="animation-delay: 0.7s;">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-[color:var(--color-foreground)] mb-4">
                        PhD Akademi güvencesiyle sınavlara sıfırdan başlayarak hazırlanın
                    </h2>
                    <p class="text-xl text-[color:var(--color-muted-foreground)] max-w-3xl mx-auto">
                        YDS, YÖKDİL, TIPDİL gibi sınavlara hazırlanan kişilere destek olmak için tasarlanmıştır
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                    <div class="card p-8 text-center">
                        <div
                            class="w-16 h-16 bg-[color:var(--color-primary)] rounded-xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8 text-[color:var(--color-primary-foreground)]" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-[color:var(--color-foreground)] mb-3">
                            A1-C2 Genel İngilizce Konuşma ve Yazma Dersleri
                        </h3>
                        <p class="text-[color:var(--color-muted-foreground)]">
                            Gramer, kelime, okuma ve çeviri becerilerinizi web üzerinden kazanırken hocalarımız eşliğinde
                            konuşma ve yazma eğitimi de alabilirsiniz.
                        </p>
                    </div>

                    <div class="card p-8 text-center">
                        <div
                            class="w-16 h-16 bg-[color:var(--color-primary)] rounded-xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8 text-[color:var(--color-primary-foreground)]" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-[color:var(--color-foreground)] mb-3">
                            Makale ve Özet Çevirileri
                        </h3>
                        <p class="text-[color:var(--color-muted-foreground)]">
                            Uzman tercümanlarımıza çevirilerinizi PhD Akademi güvencesiyle yaptırabilirsiniz.
                        </p>
                    </div>

                    <div class="card p-8 text-center">
                        <div
                            class="w-16 h-16 bg-[color:var(--color-primary)] rounded-xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8 text-[color:var(--color-primary-foreground)]" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-[color:var(--color-foreground)] mb-3">
                            Quiz
                        </h3>
                        <p class="text-[color:var(--color-muted-foreground)]">
                            Seviyenize ve alanınıza uygun gramer ve kelime sorularından oluşan sınavlar hazırlayıp kendinizi
                            test edebilir ve bilmediğiniz konuları çözümlerden öğrenebilirsiniz.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Testimonials Section -->
            <div class="mb-16 animate-fade-in" style="animation-delay: 0.8s;">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-[color:var(--color-foreground)] mb-4">
                        Öğrencilerimiz Ne Diyor?
                    </h2>
                    <p class="text-xl text-[color:var(--color-muted-foreground)] max-w-3xl mx-auto">
                        Başarıya ulaşan öğrencilerimizin deneyimlerini ve akademik yolculuklarını keşfedin
                    </p>
                </div>

                <div class="relative max-w-6xl mx-auto">
                    <div class="flex overflow-hidden" id="testimonialSlider">
                        <div class="min-w-full testimonial-slide">
                            <div class="grid md:grid-cols-3 gap-8">
                                <div class="card text-center p-8">
                                    <p class="text-[color:var(--color-muted-foreground)] mb-6 italic">
                                        "YÖKDİL sınavına hazırlanırken çok zorlandım ama PhD Akademi'nin sistematik
                                        yaklaşımı sayesinde hedefime ulaştım. Özellikle kişisel danışmanımın desteği paha
                                        biçilemezdi."
                                    </p>
                                    <h4 class="font-bold text-[color:var(--color-foreground)] text-lg">Ayşe Yılmaz</h4>
                                    <p class="text-sm text-[color:var(--color-muted-foreground)]">YÖKDİL - 85 Puan</p>
                                </div>

                                <div class="card text-center p-8">
                                    <p class="text-[color:var(--color-muted-foreground)] mb-6 italic">
                                        "3 ay gibi kısa bir sürede TOEFL'dan istediğim puanı aldım. Video dersler çok
                                        kaliteli, Kelibu uygulamasıise kelime öğrenmemi inanılmaz hızlandırdı."
                                    </p>
                                    <h4 class="font-bold text-[color:var(--color-foreground)] text-lg">Mehmet Kaya</h4>
                                    <p class="text-sm text-[color:var(--color-muted-foreground)]">TOEFL - 102 Puan</p>
                                </div>

                                <div class="card text-center p-8">
                                    <p class="text-[color:var(--color-muted-foreground)] mb-6 italic">
                                        "IELTS'den 7.5 almak için tam 6 ay çalıştım. Her gün yapılan takip ve düzenli
                                        ödevler gerçekten işe yaradı. Artık yurtdışı hayalim gerçek oldu!"
                                    </p>
                                    <h4 class="font-bold text-[color:var(--color-foreground)] text-lg">Zeynep Demir</h4>
                                    <p class="text-sm text-[color:var(--color-muted-foreground)]">IELTS - 7.5 Band</p>
                                </div>
                            </div>
                        </div>

                        <div class="min-w-full testimonial-slide">
                            <div class="grid md:grid-cols-3 gap-8">
                                <div class="card text-center p-8">
                                    <p class="text-[color:var(--color-muted-foreground)] mb-6 italic">
                                        "Başlangıçta İngilizcem çok zayıftı. Ama eğitmenlerim hiç pes etmedi, adım adım
                                        ilerledik. Şimdi YDS'den 80 aldım ve akademik kariyerime devam ediyorum."
                                    </p>
                                    <h4 class="font-bold text-[color:var(--color-foreground)] text-lg">Can Öztürk</h4>
                                    <p class="text-sm text-[color:var(--color-muted-foreground)]">YDS - 80 Puan</p>
                                </div>

                                <div class="card text-center p-8">
                                    <p class="text-[color:var(--color-muted-foreground)] mb-6 italic">
                                        "Esnek çalışma saatleri sayesinde tam zamanlı işimin yanında hazırlandım. Canlı
                                        dersler ve kayıtlı içerikler mükemmel bir kombinasyon."
                                    </p>
                                    <h4 class="font-bold text-[color:var(--color-foreground)] text-lg">Elif Şahin</h4>
                                    <p class="text-sm text-[color:var(--color-muted-foreground)]">TOEFL - 95 Puan</p>
                                </div>

                                <div class="card text-center p-8">
                                    <p class="text-[color:var(--color-muted-foreground)] mb-6 italic">
                                        "Grammar uygulaması sayesinde zayıf olduğum grammar konularını güçlendirdim. Şimdi
                                        çok daha özgüvenle konuşuyor ve yazıyorum."
                                    </p>
                                    <h4 class="font-bold text-[color:var(--color-foreground)] text-lg">Burak Arslan</h4>
                                    <p class="text-sm text-[color:var(--color-muted-foreground)]">IELTS - 7.0 Band</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-center items-center mt-8 space-x-4">
                        <button onclick="prevTestimonial()"
                            class="w-12 h-12 rounded-full bg-[color:var(--color-muted)] hover:bg-[color:var(--color-primary)] transition-all flex items-center justify-center">
                            <svg class="w-6 h-6 text-[color:var(--color-foreground)]" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>

                        <div class="flex space-x-2">
                            <button onclick="goToSlide(0)"
                                class="slider-dot w-3 h-3 rounded-full bg-[color:var(--color-primary)] transition-all"></button>
                            <button onclick="goToSlide(1)"
                                class="slider-dot w-3 h-3 rounded-full bg-[color:var(--color-muted)] transition-all"></button>
                        </div>

                        <button onclick="nextTestimonial()"
                            class="w-12 h-12 rounded-full bg-[color:var(--color-muted)] hover:bg-[color:var(--color-primary)] transition-all flex items-center justify-center">
                            <svg class="w-6 h-6 text-[color:var(--color-foreground)]" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <script>
                let currentSlide = 0;
                const totalSlides = 2;

                function updateSlider() {
                    const slider = document.getElementById('testimonialSlider');
                    slider.style.transform = `translateX(-${currentSlide * 100}%)`;
                    slider.style.transition = 'transform 0.5s ease-in-out';

                    const dots = document.querySelectorAll('.slider-dot');
                    dots.forEach((dot, index) => {
                        if (index === currentSlide) {
                            dot.classList.add('bg-[color:var(--color-primary)]');
                            dot.classList.remove('bg-[color:var(--color-muted)]');
                        } else {
                            dot.classList.remove('bg-[color:var(--color-primary)]');
                            dot.classList.add('bg-[color:var(--color-muted)]');
                        }
                    });
                }

                function nextTestimonial() {
                    currentSlide = (currentSlide + 1) % totalSlides;
                    updateSlider();
                }

                function prevTestimonial() {
                    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
                    updateSlider();
                }

                function goToSlide(index) {
                    currentSlide = index;
                    updateSlider();
                }
            </script>

            <!-- Stats Section -->
            <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-8 text-center animate-fade-in"
                style="animation-delay: 0.9s;">
                <div>
                    <div class="text-3xl font-bold text-[color:var(--color-primary)] mb-1">95%</div>
                    <div class="text-sm text-[color:var(--color-muted-foreground)]">Sınav Başarı Oranı</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-[color:var(--color-primary)] mb-1">10k+</div>
                    <div class="text-sm text-[color:var(--color-muted-foreground)]">Aktif Öğrenci</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-[color:var(--color-primary)] mb-1">24/7</div>
                    <div class="text-sm text-[color:var(--color-muted-foreground)]">Destek Hizmeti</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-[color:var(--color-primary)] mb-1">5⭐</div>
                    <div class="text-sm text-[color:var(--color-muted-foreground)]">Öğrenci Memnuniyeti</div>
                </div>
            </div>
        </div>
    </div>
@endsection
