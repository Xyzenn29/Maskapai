@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-slate-800 mb-2 fade-in-up">Riwayat Pesanan</h1>
            <p class="text-slate-600 fade-in-up stagger-1">Lihat semua pesanan yang telah selesai atau dibatalkan</p>
        </div>

        @if($bookings->count() > 0)
            <div class="space-y-4">
                @foreach($bookings as $index => $booking)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover-lift fade-in-up stagger-{{ ($index % 6) + 1 }}">
                        <div class="p-6">

                            <!-- HEADER -->
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center gap-3">
                                    <span class="text-xl">
                                        @if($booking->status == 'confirmed') ✅ @endif
                                    </span>

                                    <div>
                                        <p class="font-bold text-slate-800">{{ $booking->booking_code }}</p>

                                        <p class="text-sm text-slate-500">
                                            @if($booking->status == 'paid')
                                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Lunas</span>
                                            @elseif($booking->status == 'cancelled')
                                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Dibatalkan</span>
                                            @else
                                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">Proses</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <p class="text-sm text-slate-500">
                                    {{ $booking->updated_at->format('d M Y') }}
                                </p>
                            </div>

                            <!-- FLIGHT INFO -->
                            <div class="bg-slate-50 rounded-lg p-4">
                                <div class="grid grid-cols-3 gap-4 items-center">
                                    
                                    <div>
                                        <p class="text-2xl font-bold text-slate-800">
                                            {{ $booking->flight->departure_time->format('H:i') }}
                                        </p>
                                        <p class="text-sm text-slate-500">
                                            {{ $booking->flight->departure_time->format('d M Y') }}
                                        </p>
                                        <p class="font-semibold text-slate-700 mt-1">
                                            {{ $booking->flight->originAirport->code }}
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            {{ $booking->flight->originAirport->city }}
                                        </p>
                                    </div>

                                    <div class="text-center">
                                        <p class="text-xs text-slate-500 mb-2">
                                            {{ $booking->flight->airline_name }}
                                        </p>

                                        <svg class="w-full h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                        </svg>

                                        <p class="text-xs text-slate-500 mt-2">
                                            {{ $booking->flight->flight_number }}
                                        </p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-2xl font-bold text-slate-800">
                                            {{ $booking->flight->arrival_time->format('H:i') }}
                                        </p>
                                        <p class="text-sm text-slate-500">
                                            {{ $booking->flight->arrival_time->format('d M Y') }}
                                        </p>
                                        <p class="font-semibold text-slate-700 mt-1">
                                            {{ $booking->flight->destinationAirport->code }}
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            {{ $booking->flight->destinationAirport->city }}
                                        </p>
                                    </div>

                                </div>
                            </div>

                            <!-- PRICE -->
                            <div class="flex items-center justify-between mt-4">
                                <div>
                                    <p class="text-slate-600 text-sm">
                                        {{ $booking->passengers }} Penumpang
                                    </p>
                                    <p class="text-2xl font-bold text-slate-800">
                                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            <!-- BUTTONS -->
                            <div class="mt-4 flex gap-3">

                                @if($booking->status == 'paid' || $booking->status == 'confirmed')

                                    <a href="{{ route('user.ticket', $booking->id) }}"
                                       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition">
                                        Lihat E-Tiket
                                    </a>

                                    <!-- 🔥 TAMBAHAN: DOWNLOAD BUTTON -->
                                    <a href="{{ route('user.ticket.print', $booking->id) }}"
                                        target="_blank"
                                        class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 transition">
                                         Save E-Tiket
                                     </a>

                                @else
                                    <span class="text-xs text-slate-500">
                                        Tiket tersedia setelah pembayaran
                                    </span>
                                @endif

                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $bookings->links() }}
            </div>

        @else
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-4xl">📋</span>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-2">Belum Ada Riwayat</h3>
                <p class="text-slate-600">Riwayat pesanan Anda akan muncul di sini</p>
            </div>
        @endif

    </div>
</div>
@endsection