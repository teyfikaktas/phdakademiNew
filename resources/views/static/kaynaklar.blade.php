@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white py-16 px-4 sm:px-6 lg:px-8 font-serif text-gray-800 antialiased">
    <div class="max-w-7xl mx-auto">

        <header class="text-center mb-16 border-b border-indigo-400 pb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2 tracking-wide">
                 AKADEMİK SINAV KAYNAKLARIMIZ
            </h1>
            <p class="text-xl text-gray-600 font-light italic mt-4">
                PHD AKADEMİ Kitapları, Uzman Çeviri ve Analiz Videoları ile Desteklenir
            </p>
        </header>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

            @foreach ($courses as $course)
                <div class="bg-white rounded-xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden border-t-4 border-indigo-600">
                    
                    <div class="relative">
                        <img src="{{ asset('images/' . $course['image']) }}" alt="{{ $course['name'] }} Kitap Kapağı" class="w-full h-56 object-cover object-top">
                        <div class="absolute inset-0 bg-black/30 flex items-end p-6">
                            <h2 class="text-3xl font-black text-white drop-shadow-lg">{{ $course['name'] }}</h2>
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        
                        <p class="text-gray-700 font-medium">{{ $course['description'] }}</p>

                        <div class="space-y-2 text-sm pt-3 border-t border-gray-100">
                            @foreach ($course['details'] as $key => $value)
                                <div class="flex justify-between items-center text-gray-600">
                                    <span class="font-semibold text-gray-800">{{ $key }}:</span>
                                    <span>{{ $value }}</span>
                                </div>
                            @endforeach
                            <div class="flex justify-between items-center text-gray-600 border-t border-gray-100 pt-2">
                                <span class="font-semibold text-gray-800">Seviye:</span>
                                <span class="font-bold text-indigo-600">{{ $course['level'] }}</span>
                            </div>
                        </div>

                        <div class="pt-4 flex justify-between gap-3">
                            <a href="#" class="flex-1 text-center bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 rounded-lg transition-colors text-sm">
                                Kitabı Gör
                            </a>
                            <a href="https://www.phdakademi.com/video-analiz/{{ $course['id'] }}" target="_blank" class="flex-1 text-center bg-white hover:bg-gray-50 text-indigo-700 font-medium py-2.5 rounded-lg border border-indigo-600 transition-colors text-sm">
                                Video Analizlerini İzle
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
        
        <div class="mt-16 text-center bg-yellow-50 p-8 rounded-xl border border-yellow-200">
            <h3 class="text-2xl font-bold text-yellow-800 mb-3">Tüm Kaynaklar Dijital Uygulamalarımızla Desteklenmektedir</h3>
            <p class="text-lg text-yellow-700">Tüm kitaplarımızdaki kelimeler, Kelibu uygulaması üzerinden günlük tekrarlar için otomatik olarak sisteme entegre edilmiştir. Bu sayede basılı ve dijital öğrenme sürecini eksiksiz bir şekilde yönetebilirsiniz.</p>
        </div>

    </div>
</div>
@endsection