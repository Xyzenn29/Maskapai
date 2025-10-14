@extends('layouts.app')

@section('title', 'Dashboard Pengguna')

@section('content')
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-slate-800 mb-2 fade-in-up">Pesanan Saya</h1>
            <p class="text-slate-600 fade-in-up stagger-1">Kelola semua pesanan penerbangan Anda</p>
        </div>

        @if($bookings->count() > 0)
            <div class="space-y-4">
                @foreach($bookings as $index => $booking)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover-lift fade-in-up stagger-{{ ($index % 6) + 1 }}">
                        <div class="p-6">
                            <!-- Status Badge -->
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center gap-3">
                                    <span class="text-xl">
                                        @if($booking->status == 'pending') ⏳
                                        @elseif($booking->status == 'confirmed') ✅
                                        @else ❌
                                        @endif
                                    </span>
                                    <div>
                                        <p class="font-bold text-slate-800">{{ $booking->booking_code }}</p>
                                        <p class="text-sm text-slate-500">
                                            @if($booking->status == 'pending')
                                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">Menunggu Konfirmasi</span>
                                            @elseif($booking->status == 'confirmed')
                                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Dikonfirmasi</span>
                                            @else
                                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Dibatalkan</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <p class="text-sm text-slate-500">{{ $booking->created_at->format('d M Y') }}</p>
                            </div>

                            <!-- Flight Info -->
                            <div class="bg-slate-50 rounded-lg p-4 mb-4">
                                <div class="grid grid-cols-3 gap-4 items-center">
                                    <div>
                                        <p class="text-2xl font-bold text-slate-800">{{ $booking->flight->departure_time->format('H:i') }}</p>
                                        <p class="text-sm text-slate-500">{{ $booking->flight->departure_time->format('d M Y') }}</p>
                                        <p class="font-semibold text-slate-700 mt-1">{{ $booking->flight->originAirport->code }}</p>
                                        <p class="text-xs text-slate-500">{{ $booking->flight->originAirport->city }}</p>
                                    </div>
                                    
                                    <div class="text-center">
                                        <p class="text-xs text-slate-500 mb-2">{{ $booking->flight->airline_name }}</p>
                                        <svg class="w-full h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                        </svg>
                                        <p class="text-xs text-slate-500 mt-2">{{ $booking->flight->flight_number }}</p>
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="text-2xl font-bold text-slate-800">{{ $booking->flight->arrival_time->format('H:i') }}</p>
                                        <p class="text-sm text-slate-500">{{ $booking->flight->arrival_time->format('d M Y') }}</p>
                                        <p class="font-semibold text-slate-700 mt-1">{{ $booking->flight->destinationAirport->code }}</p>
                                        <p class="text-xs text-slate-500">{{ $booking->flight->destinationAirport->city }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Details & Actions -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-slate-600 text-sm">{{ $booking->passengers }} Penumpang</p>
                                    <p class="text-2xl font-bold text-slate-800">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                                </div>
                                
                                @if($booking->status == 'pending')
                                    <div class="flex gap-2">
                                        <a href="{{ route('user.checkout', $booking) }}" class="bg-slate-700 text-white px-4 py-2 rounded-lg hover:bg-slate-800 transition btn-3d text-sm">
                                            Detail
                                        </a>
                                        <form method="POST" action="{{ route('user.booking.cancel', $booking) }}" onsubmit="return confirm('Yakin ingin membatalkan?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm">
                                                Batalkan
                                            </button>
                                        </form>
                                    </div>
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
                <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6 floating">
                    <span class="text-4xl">🎫</span>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-2">Belum Ada Pesanan</h3>
                <p class="text-slate-600 mb-6">Mulai pesan penerbangan Anda sekarang</p>
                <a href="{{ route('user.search') }}" class="inline-block bg-slate-700 text-white px-8 py-3 rounded-lg hover:bg-slate-800 transition btn-3d font-medium">
                    Cari Penerbangan
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
