@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section with 3D Animation -->
<section class="relative overflow-hidden bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-20">
    <!-- Animated Plane -->
    <div class="absolute top-1/4 left-0 w-full h-20 plane-animation opacity-30">
        <svg class="w-20 h-20 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/>
        </svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center">
            <h1 class="text-5xl md:text-6xl font-bold text-slate-800 mb-6 fade-in-up">
                Terbang ke Mana Saja<br>
                <span class="text-slate-600">Dengan Nyaman</span>
            </h1>
            <p class="text-xl text-slate-600 mb-8 max-w-2xl mx-auto fade-in-up stagger-1">
                Temukan penerbangan terbaik dengan harga terjangkau. Pesan sekarang dan nikmati perjalanan yang tak terlupakan.
            </p>
            
            <!-- Search Box with 3D Effect -->
            <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl p-8 card-3d fade-in-up stagger-2">
                <form action="{{ route('user.search') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-700">Dari</label>
                        <input type="text" name="origin" placeholder="Kota asal" 
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent transition">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-700">Ke</label>
                        <input type="text" name="destination" placeholder="Kota tujuan" 
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent transition">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-700">Tanggal</label>
                        <input type="date" name="date" 
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent transition">
                    </div>
                    <div class="md:col-span-3">
                        <button type="submit" class="w-full bg-slate-700 text-white py-3 px-6 rounded-lg hover:bg-slate-800 transition btn-3d font-medium text-lg">
                            Cari Penerbangan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 floating">
        <div class="w-20 h-20 bg-blue-200/30 rounded-full blur-xl"></div>
    </div>
    <div class="absolute bottom-20 right-10 floating" style="animation-delay: 1s;">
        <div class="w-32 h-32 bg-slate-300/30 rounded-full blur-xl"></div>
    </div>
</section>

<!-- Featured Flights -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-slate-800 mb-4">Penerbangan Unggulan</h2>
            <p class="text-slate-600">Dapatkan penawaran terbaik untuk destinasi populer</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($featuredFlights as $index => $flight)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover-lift fade-in-up stagger-{{ ($index % 6) + 1 }}">
                    <div class="bg-gradient-to-br from-slate-600 to-slate-700 p-6 text-white">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-medium bg-white/20 px-3 py-1 rounded-full">{{ $flight->airline_name }}</span>
                            <span class="text-2xl">✈️</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-3xl font-bold">{{ $flight->originAirport->code }}</p>
                                <p class="text-sm opacity-90">{{ $flight->originAirport->city }}</p>
                            </div>
                            <div class="flex-1 mx-4">
                                <svg class="w-full h-6 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </div>
                            <div class="text-right">
                                <p class="text-3xl font-bold">{{ $flight->destinationAirport->code }}</p>
                                <p class="text-sm opacity-90">{{ $flight->destinationAirport->city }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <p class="text-sm text-slate-500">Keberangkatan</p>
                                <p class="font-semibold text-slate-800">{{ $flight->departure_time->format('d M Y, H:i') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-slate-500">Kursi Tersedia</p>
                                <p class="font-semibold text-slate-800">{{ $flight->available_seats }} kursi</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t">
                            <div>
                                <p class="text-2xl font-bold text-slate-800">Rp {{ number_format($flight->price, 0, ',', '.') }}</p>
                                <p class="text-sm text-slate-500">per orang</p>
                            </div>
                            @auth
                                <a href="{{ route('user.flight.show', $flight) }}" class="bg-slate-700 text-white px-6 py-2 rounded-lg hover:bg-slate-800 transition btn-3d">
                                    Pesan
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="bg-slate-700 text-white px-6 py-2 rounded-lg hover:bg-slate-800 transition btn-3d">
                                    Login untuk Pesan
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-slate-500">Belum ada penerbangan tersedia</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Popular Destinations -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-slate-800 mb-4">Destinasi Populer</h2>
            <p class="text-slate-600">Jelajahi kota-kota favorit wisatawan</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            @foreach($popularDestinations as $index => $airport)
                <div class="bg-white rounded-xl shadow-md p-6 text-center hover-lift fade-in-up stagger-{{ ($index % 6) + 1 }}">
                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 floating">
                        <span class="text-2xl">🌍</span>
                    </div>
                    <h3 class="font-bold text-slate-800 mb-1">{{ $airport->city }}</h3>
                    <p class="text-sm text-slate-500">{{ $airport->code }}</p>
                    <p class="text-xs text-slate-400 mt-2">{{ $airport->arriving_flights_count }} penerbangan</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center p-8 rounded-xl bg-slate-50 hover-lift fade-in-up stagger-1">
                <div class="w-16 h-16 bg-slate-700 text-white rounded-full flex items-center justify-center mx-auto mb-4 floating">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Pemesanan Mudah</h3>
                <p class="text-slate-600">Proses pemesanan yang cepat dan mudah dalam hitungan menit</p>
            </div>

            <div class="text-center p-8 rounded-xl bg-slate-50 hover-lift fade-in-up stagger-2">
                <div class="w-16 h-16 bg-slate-700 text-white rounded-full flex items-center justify-center mx-auto mb-4 floating" style="animation-delay: 0.5s;">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Harga Terjangkau</h3>
                <p class="text-slate-600">Dapatkan harga terbaik untuk semua destinasi impian Anda</p>
            </div>

            <div class="text-center p-8 rounded-xl bg-slate-50 hover-lift fade-in-up stagger-3">
                <div class="w-16 h-16 bg-slate-700 text-white rounded-full flex items-center justify-center mx-auto mb-4 floating" style="animation-delay: 1s;">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Support 24/7</h3>
                <p class="text-slate-600">Tim dukungan kami siap membantu Anda kapan saja</p>
            </div>
        </div>
    </div>
</section>
@endsection
