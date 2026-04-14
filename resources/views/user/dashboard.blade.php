@extends('layouts.app')

@section('title', 'Dashboard Pengguna')

@section('content')
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-6 sm:py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6 sm:mb-8">
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-slate-800 mb-2 fade-in-up">Penerbangan Tersedia</h1>
            <p class="text-sm sm:text-base text-slate-600 fade-in-up stagger-1">Jelajahi semua penerbangan yang dibuat oleh admin dan maskapai</p>
        </div>

        @if($flights->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                @foreach($flights as $index => $flight)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover-lift fade-in-up stagger-{{ ($index % 6) + 1 }}">
                        <div class="bg-gradient-to-br from-slate-600 to-slate-700 p-4 sm:p-6 text-white">
                            <div class="flex items-center justify-between mb-3 sm:mb-4">
                                <span class="text-xs sm:text-sm font-medium bg-white/20 px-2 sm:px-3 py-1 rounded-full">{{ $flight->airline_name }}</span>
                                <span class="text-xl sm:text-2xl">✈️</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-2xl sm:text-3xl font-bold">{{ $flight->originAirport->code }}</p>
                                    <p class="text-xs sm:text-sm opacity-90">{{ $flight->originAirport->city }}</p>
                                </div>
                                <div class="flex-1 mx-2 sm:mx-4">
                                    <svg class="w-full h-4 sm:h-6 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                    </svg>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl sm:text-3xl font-bold">{{ $flight->destinationAirport->code }}</p>
                                    <p class="text-xs sm:text-sm opacity-90">{{ $flight->destinationAirport->city }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 sm:p-6">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-3 sm:mb-4 gap-2 sm:gap-0">
                                <div>
                                    <p class="text-xs sm:text-sm text-slate-500">Keberangkatan</p>
                                    <p class="text-sm sm:text-base font-semibold text-slate-800">{{ $flight->departure_time->format('d M Y, H:i') }}</p>
                                </div>
                                <div class="sm:text-right">
                                    <p class="text-xs sm:text-sm text-slate-500">Kursi Tersedia</p>
                                    <p class="text-sm sm:text-base font-semibold text-slate-800">{{ $flight->available_seats }} kursi</p>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between pt-3 sm:pt-4 border-t gap-3 sm:gap-0">
                                <div>
                                    <p class="text-xl sm:text-2xl font-bold text-slate-800">Rp {{ number_format($flight->price, 0, ',', '.') }}</p>
                                    <p class="text-xs sm:text-sm text-slate-500">per orang</p>
                                </div>
                                <a href="{{ route('user.flight.show', $flight) }}" class="w-full sm:w-auto text-center bg-slate-700 text-white px-4 sm:px-6 py-2 rounded-lg hover:bg-slate-800 transition btn-3d text-sm sm:text-base">
                                    Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 sm:mt-8">
                {{ $flights->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-lg p-8 sm:p-12 text-center">
                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6 floating">
                    <span class="text-3xl sm:text-4xl">✈️</span>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-slate-800 mb-2">Belum Ada Penerbangan</h3>
                <p class="text-sm sm:text-base text-slate-600 mb-4 sm:mb-6">Belum ada penerbangan tersedia saat ini</p>
            </div>
        @endif
    </div>
</div>
@endsection
