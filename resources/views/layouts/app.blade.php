<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width-device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Phd Akademi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-nunito antialiased bg-white">
    <div class="fixed top-4 right-4 z-50">
        <button id="theme-toggle" class="bg-white text-slate-700 p-2 rounded-full shadow-lg hover:bg-gray-100 transition-colors">
            <svg class="sun-icon w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path>
            </svg>
            <svg class="moon-icon w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path d="M17.293 13.293A8 8 0 716.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
            </svg>
        </button>
    </div>

    <div class="w-full h-1 bg-gradient-to-r from-blue-600 via-yellow-400 to-red-500"></div>

    <nav class="bg-white border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0">
                    <a href="/" class="flex items-center">
                        <img 
                            src="{{ asset('images/phd_logo.png') }}" 
                            alt="{{ config('app.name', 'Phd Akademi') }}" 
                            class="h-10 w-auto"
                        >
                    </a>
                </div>
                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}"  class="text-gray-700 hover:text-slate-700 font-medium text-base transition-colors">
                        Anasayfa
                    </a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-slate-700 font-medium text-base transition-colors">
                        Hakkımızda
                    </a>
                    <a href="#" class="text-gray-700 hover:text-slate-700 font-medium text-base transition-colors">
                        Hizmetlerimiz
                    </a>
<a href="{{ route('kaynaklar') }}" class="text-gray-700 hover:text-slate-700 font-medium text-base transition-colors">
    Kaynaklar
</a>
                    <a href="#" class="text-gray-700 hover:text-slate-700 font-medium text-base transition-colors">
                        İletişim
                    </a>
                </div>

                <div class="flex-shrink-0">
                    <a href="#" class="inline-flex items-center px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-base rounded-full transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        Öğrenme Paneli
                    </a>
                </div>

                <div class="md:hidden">
                    <button type="button" class="text-gray-700 hover:text-slate-700 p-2">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <main class="min-h-screen bg-[color:var(--color-background)]">
        @yield('content')
    </main>

<footer class="border-t border-[color:var(--color-border)] bg-[color:var(--color-background)] py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-center mb-8">
            <img 
                src="{{ asset('images/phd_logo.png') }}" 
                alt="{{ config('app.name', 'Laravel') }}" 
                class="h-12 w-auto"
            >
        </div>

        <div class="flex justify-center space-x-6 mb-8">
            <a href="#" class="text-[color:var(--color-muted-foreground)] hover:text-blue-500 transition-colors text-2xl">
                <i class="fab fa-facebook"></i>
            </a>
            <a href="#" class="text-[color:var(--color-muted-foreground)] hover:text-blue-400 transition-colors text-2xl">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="#" class="text-[color:var(--color-muted-foreground)] hover:text-pink-500 transition-colors text-2xl">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="#" class="text-[color:var(--color-muted-foreground)] hover:text-red-600 transition-colors text-2xl">
                <i class="fab fa-youtube"></i>
            </a>
        </div>

        <div class="flex flex-wrap justify-center gap-6 mb-6 text-sm">
            <a href="{{ route('legal.mesafeli-satis') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-foreground)] transition-colors">
                Mesafeli Satış Sözleşmesi
            </a>
            <a href="{{ route('legal.uyelik-sozlesmesi') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-foreground)] transition-colors">
                Üyelik Sözleşmesi
            </a>
            <a href="{{ route('legal.gizlilik') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-foreground)] transition-colors">
                Gizlilik Politikası
            </a>
            <a href="{{ route('legal.kvkk') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-foreground)] transition-colors">
                KVKK Aydınlatma Metni
            </a>

            <a href="{{ route('legal.cerez') }}" class="text-[color:var(--color-muted-foreground)] hover:text-[color:var(--color-foreground)] transition-colors">
                Çerez Politikası
            </a>
        </div>

        <div class="text-center text-[color:var(--color-muted-foreground)] text-sm">
            <p>&copy; {{ date('Y') }} PHD AKADEMİ SANAYİ VE TİCARET LİMİTED ŞİRKETİ Tüm hakları saklıdır.</p>
        </div>
    </div>
</footer>
</body>
</html>