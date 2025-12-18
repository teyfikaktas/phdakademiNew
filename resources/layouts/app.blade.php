<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased">
    <!-- Dark Mode Toggle Button -->
    <div class="fixed top-4 right-4 z-50">
        <button id="theme-toggle" class="dark-toggle">
            <svg class="sun-icon w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path>
            </svg>
            <svg class="moon-icon w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
            </svg>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="border-b border-[color:var(--color-border)] bg-[color:var(--color-background)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <a href="/" class="flex items-center">
                            <img 
                                src="{{ asset('images/phd_logo.png') }}" 
                                alt="{{ config('app.name', 'Laravel') }}" 
                                class="h-8 w-auto"
                            >
                        </a>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="#" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-foreground)] transition-colors">
                        Ana Sayfa
                    </a>
                    <a href="#" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-foreground)] transition-colors">
                        Hakkında
                    </a>
                    <a href="#" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-foreground)] transition-colors">
                        İletişim
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen bg-[color:var(--color-background)]">
        @yield('content')
    </main>

{{-- Footer Component --}}
<footer class="bg-[color:var(--color-card)] border-t border-[color:var(--color-border)] mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            
            <!-- Logo & Açıklama -->
            <div class="md:col-span-1">
                <div class="flex items-center mb-4">
                    <img src="{{ asset('images/kelibulogo.png') }}" alt="PhD Akademi" class="h-10">
                </div>
                <p class="text-[color:var(--color-muted-foreground)] text-sm mb-4">
                    Akademik başarının dijital partneri. YDS, YÖKDİL ve TOEFL sınavlarına profesyonel hazırlık.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>

            <!-- Hızlı Linkler -->
            <div>
                <h3 class="text-[color:var(--color-foreground)] font-semibold mb-4">Hızlı Linkler</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('home') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition text-sm">
                            Ana Sayfa
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition text-sm">
                            Hakkımızda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('courses') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition text-sm">
                            Kurslarımız
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('faq') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition text-sm">
                            Sıkça Sorulan Sorular
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition text-sm">
                            İletişim
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Yasal -->
            <div>
                <h3 class="text-[color:var(--color-foreground)] font-semibold mb-4">Yasal</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('legal.mesafeli-satis') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition text-sm">
                            Mesafeli Satış Sözleşmesi
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('legal.gizlilik') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition text-sm">
                            Gizlilik Politikası
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('legal.kullanim') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition text-sm">
                            Kullanım Koşulları
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('legal.kvkk') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition text-sm">
                            KVKK Aydınlatma Metni
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('legal.cerez') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition text-sm">
                            Çerez Politikası
                        </a>
                    </li>
                </ul>
            </div>

            <!-- İletişim -->
            <div>
                <h3 class="text-[color:var(--color-foreground)] font-semibold mb-4">İletişim</h3>
                <ul class="space-y-3">
                    <li class="flex items-start text-sm">
                        <i class="fas fa-map-marker-alt text-[color:var(--color-primary)] mr-3 mt-1"></i>
                        <span class="text-[color:var(--color-muted-foreground)]">
                            Örnek Mahallesi, Akademi Sokak No:123<br>İstanbul, Türkiye
                        </span>
                    </li>
                    <li class="flex items-center text-sm">
                        <i class="fas fa-phone text-[color:var(--color-primary)] mr-3"></i>
                        <a href="tel:+902125550000" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition">
                            +90 (212) 555 00 00
                        </a>
                    </li>
                    <li class="flex items-center text-sm">
                        <i class="fas fa-envelope text-[color:var(--color-primary)] mr-3"></i>
                        <a href="mailto:info@phdakademi.com" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition">
                            info@phdakademi.com
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Alt Bilgi -->
        <div class="border-t border-[color:var(--color-border)] mt-8 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-[color:var(--color-muted-foreground)] text-sm mb-4 md:mb-0">
                    © {{ date('Y') }} PhD Akademi. Tüm hakları saklıdır.
                </p>
                <div class="flex items-center space-x-4">
                    <a href="https://play.google.com" target="_blank" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition">
                        <i class="fab fa-google-play text-2xl"></i>
                    </a>
                    <a href="https://apps.apple.com" target="_blank" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-primary)] transition">
                        <i class="fab fa-app-store-ios text-2xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

{{-- Scroll to Top Button --}}
<button id="scrollToTop" class="fixed bottom-8 right-8 w-12 h-12 bg-[color:var(--color-primary)] text-white rounded-full shadow-lg hover:shadow-xl transition-all opacity-0 pointer-events-none z-50">
    <i class="fas fa-arrow-up"></i>
</button>

<script>
    // Scroll to Top functionality
    const scrollButton = document.getElementById('scrollToTop');
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            scrollButton.classList.remove('opacity-0', 'pointer-events-none');
        } else {
            scrollButton.classList.add('opacity-0', 'pointer-events-none');
        }
    });
    
    scrollButton.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>
</body>
</html>