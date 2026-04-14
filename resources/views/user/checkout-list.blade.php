@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-6 sm:py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6 sm:mb-8">
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-slate-800 mb-2 fade-in-up">Checkout</h1>
            <p class="text-sm sm:text-base text-slate-600 fade-in-up stagger-1">Pesanan yang menunggu konfirmasi</p>
        </div>

        @if($bookings->count() > 0)
            <div class="space-y-4">
                @foreach($bookings as $index => $booking)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover-lift fade-in-up stagger-{{ ($index % 6) + 1 }}">
                        <div class="p-4 sm:p-6">
                            <!-- Status Badge -->
                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4 gap-2">
                                <div class="flex items-center gap-2 sm:gap-3">
                                    <span class="text-lg sm:text-xl">⏳</span>
                                    <div>
                                        <p class="text-sm sm:text-base font-bold text-slate-800">{{ $booking->booking_code }}</p>
                                        <p class="text-xs sm:text-sm text-slate-500">
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">Menunggu Konfirmasi</span>
                                        </p>
                                    </div>
                                </div>
                                <p class="text-xs sm:text-sm text-slate-500">{{ $booking->created_at->format('d M Y') }}</p>
                            </div>

                            <!-- Flight Info -->
                            <div class="bg-slate-50 rounded-lg p-3 sm:p-4 mb-4">
                                <div class="grid grid-cols-3 gap-2 sm:gap-4 items-center">
                                    <div>
                                        <p class="text-lg sm:text-2xl font-bold text-slate-800">{{ $booking->flight->departure_time->format('H:i') }}</p>
                                        <p class="text-xs sm:text-sm text-slate-500">{{ $booking->flight->departure_time->format('d M Y') }}</p>
                                        <p class="text-sm sm:text-base font-semibold text-slate-700 mt-1">{{ $booking->flight->originAirport->code }}</p>
                                        <p class="text-xs text-slate-500">{{ $booking->flight->originAirport->city }}</p>
                                    </div>
                                    
                                    <div class="text-center">
                                        <p class="text-xs text-slate-500 mb-1 sm:mb-2 truncate">{{ $booking->flight->airline_name }}</p>
                                        <svg class="w-full h-4 sm:h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                        </svg>
                                        <p class="text-xs text-slate-500 mt-1 sm:mt-2">{{ $booking->flight->flight_number }}</p>
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="text-lg sm:text-2xl font-bold text-slate-800">{{ $booking->flight->arrival_time->format('H:i') }}</p>
                                        <p class="text-xs sm:text-sm text-slate-500">{{ $booking->flight->arrival_time->format('d M Y') }}</p>
                                        <p class="text-sm sm:text-base font-semibold text-slate-700 mt-1">{{ $booking->flight->destinationAirport->code }}</p>
                                        <p class="text-xs text-slate-500">{{ $booking->flight->destinationAirport->city }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Details & Actions -->
                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-0">
                                <div>
                                    <p class="text-slate-600 text-xs sm:text-sm">{{ $booking->passengers }} Penumpang</p>
                                    <p class="text-xl sm:text-2xl font-bold text-slate-800">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                                </div>
                                
                                <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
    
                                    <!-- Button Bayar -->
                                    <a href="{{ route('user.payment', $booking) }}" 
                                       class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition btn-3d text-sm text-center">
                                        Bayar
                                    </a>
                                
                                    <!-- Button Detail -->
                                    <a href="{{ route('user.checkout', $booking) }}" 
                                       class="bg-slate-700 text-white px-4 py-2 rounded-lg hover:bg-slate-800 transition btn-3d text-sm text-center">
                                        Detail
                                    </a>
                                    <form method="POST" action="{{ route('user.booking.cancel', $booking) }}" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')" class="w-full sm:w-auto">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm">
                                            Batalkan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 sm:mt-8">
                {{ $bookings->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-lg p-8 sm:p-12 text-center">
                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6 floating">
                    <span class="text-3xl sm:text-4xl">🛒</span>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-slate-800 mb-2">Tidak Ada Pesanan di Checkout</h3>
                <p class="text-sm sm:text-base text-slate-600 mb-4 sm:mb-6">Semua pesanan Anda sudah dikonfirmasi atau belum ada pesanan</p>
                <a href="{{ route('user.dashboard') }}" class="inline-block bg-slate-700 text-white px-6 sm:px-8 py-2 sm:py-3 rounded-lg hover:bg-slate-800 transition btn-3d font-medium text-sm sm:text-base">
                    Lihat Penerbangan
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
