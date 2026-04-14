@extends('layouts.app')

@section('title', 'Cari Penerbangan')

@section('content')
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Search Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8 card-3d">
            <h2 class="text-2xl font-bold text-slate-800 mb-6">Cari Penerbangan</h2>

            <form action="{{ route('user.search') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Dari</label>
                    <input type="text" name="origin" value="{{ request('origin') }}" placeholder="Kota asal" 
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Ke</label>
                    <!-- FIX DI SINI -->
                    <input type="text" name="destination" value="{{ request('destination') }}" placeholder="Kota tujuan" 
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal</label>
                    <input type="date" name="date" value="{{ request('date') }}" 
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent">
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full bg-slate-700 text-white py-3 px-6 rounded-lg hover:bg-slate-800 transition btn-3d">
                        Cari
                    </button>
                </div>

            </form>
        </div>

        <!-- Results -->
        @if($flights->count() > 0)

            <h3 class="text-xl font-bold text-slate-800 mb-6">
                Ditemukan {{ $flights->total() }} penerbangan
            </h3>

            <div class="space-y-4">
                @foreach($flights as $index => $flight)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover-lift fade-in-up stagger-{{ ($index % 6) + 1 }}">
                        <div class="p-6">

                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                                <!-- Flight Info -->
                                <div class="flex-1">

                                    <div class="flex items-center gap-2 mb-4">
                                        <span class="bg-slate-100 text-slate-700 px-3 py-1 rounded-full text-sm font-medium">
                                            {{ $flight->airline_name }}
                                        </span>
                                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-medium">
                                            {{ $flight->flight_number }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-3 gap-4 items-center">

                                        <div>
                                            <p class="text-3xl font-bold text-slate-800">
                                                {{ $flight->departure_time->format('H:i') }}
                                            </p>
                                            <p class="text-sm text-slate-500">
                                                {{ $flight->departure_time->format('d M Y') }}
                                            </p>
                                            <p class="font-semibold text-slate-700 mt-1">
                                                {{ $flight->originAirport->code }}
                                            </p>
                                            <p class="text-xs text-slate-500">
                                                {{ $flight->originAirport->city }}
                                            </p>
                                        </div>

                                        <div class="text-center">
                                            <p class="text-sm text-slate-500 mb-2">
                                                {{ $flight->departure_time->diffInHours($flight->arrival_time) }}j
                                                {{ $flight->departure_time->diffInMinutes($flight->arrival_time) % 60 }}m
                                            </p>

                                            <div class="relative">
                                                <div class="border-t-2 border-slate-300"></div>
                                                <div class="absolute -top-2 left-1/2 transform -translate-x-1/2">
                                                    <svg class="w-4 h-4 text-slate-500" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/>
                                                    </svg>
                                                </div>
                                            </div>

                                            <p class="text-xs text-slate-500 mt-2">Langsung</p>
                                        </div>

                                        <div class="text-right">
                                            <p class="text-3xl font-bold text-slate-800">
                                                {{ $flight->arrival_time->format('H:i') }}
                                            </p>
                                            <p class="text-sm text-slate-500">
                                                {{ $flight->arrival_time->format('d M Y') }}
                                            </p>
                                            <p class="font-semibold text-slate-700 mt-1">
                                                {{ $flight->destinationAirport->code }}
                                            </p>
                                            <p class="text-xs text-slate-500">
                                                {{ $flight->destinationAirport->city }}
                                            </p>
                                        </div>

                                    </div>
                                </div>

                                <!-- Price -->
                                <div class="md:border-l md:pl-6 text-center md:text-right">

                                    <p class="text-sm text-slate-500 mb-1">Mulai dari</p>

                                    <p class="text-3xl font-bold text-slate-800 mb-2">
                                        Rp {{ number_format($flight->price, 0, ',', '.') }}
                                    </p>

                                    <p class="text-sm text-slate-500 mb-4">
                                        {{ $flight->available_seats }} kursi tersisa
                                    </p>

                                    <a href="{{ route('user.flight.show', $flight) }}"
                                       class="inline-block bg-slate-700 text-white px-8 py-3 rounded-lg hover:bg-slate-800 transition btn-3d font-medium">
                                        Pilih
                                    </a>

                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $flights->links() }}
            </div>

        @else
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-2">
                    Tidak Ada Penerbangan Ditemukan
                </h3>
                <p class="text-slate-600">Coba ubah kriteria pencarian Anda</p>
            </div>
        @endif

    </div>
</div>
@endsection