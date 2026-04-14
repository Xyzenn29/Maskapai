@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-6 sm:py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden card-3d fade-in-up">
            <!-- Header -->
            <div class="bg-gradient-to-br from-slate-600 to-slate-700 p-4 sm:p-6 lg:p-8 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold mb-1 sm:mb-2">Checkout</h1>
                        <p class="text-xs sm:text-sm text-slate-200">Kode Booking: {{ $booking->booking_code }}</p>
                    </div>
                    <div class="text-3xl sm:text-4xl lg:text-5xl">🎫</div>
                </div>
            </div>

            <div class="p-4 sm:p-6 lg:p-8">
                <!-- Booking Status -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 sm:p-4 mb-4 sm:mb-6">
                    <div class="flex items-start sm:items-center gap-2 sm:gap-3">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-yellow-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="text-sm sm:text-base font-semibold text-yellow-800">Status: Menunggu Konfirmasi</p>
                            <p class="text-xs sm:text-sm text-yellow-700">Pesanan Anda akan dikonfirmasi oleh admin dalam 1x24 jam</p>
                        </div>
                    </div>
                </div>

                <!-- Flight Details -->
                <div class="mb-6 sm:mb-8">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-800 mb-3 sm:mb-4">Detail Penerbangan</h2>
                    <div class="bg-slate-50 rounded-xl p-4 sm:p-6">
                        <div class="grid grid-cols-3 gap-2 sm:gap-4 items-center mb-4 sm:mb-6">
                            <div>
                                <p class="text-2xl sm:text-3xl font-bold text-slate-800">{{ $booking->flight->departure_time->format('H:i') }}</p>
                                <p class="text-xs sm:text-sm text-slate-600">{{ $booking->flight->departure_time->format('d M Y') }}</p>
                                <p class="text-base sm:text-xl font-bold text-slate-800 mt-1 sm:mt-2">{{ $booking->flight->originAirport->code }}</p>
                                <p class="text-xs sm:text-sm text-slate-600 truncate">{{ $booking->flight->originAirport->city }}</p>
                            </div>
                            
                            <div class="text-center">
                                <svg class="w-full h-6 sm:h-8 text-slate-400 mb-1 sm:mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                                <p class="text-xs sm:text-sm text-slate-600 truncate">{{ $booking->flight->airline_name }}</p>
                                <p class="text-xs text-slate-500">{{ $booking->flight->flight_number }}</p>
                            </div>
                            
                            <div class="text-right">
                                <p class="text-2xl sm:text-3xl font-bold text-slate-800">{{ $booking->flight->arrival_time->format('H:i') }}</p>
                                <p class="text-xs sm:text-sm text-slate-600">{{ $booking->flight->arrival_time->format('d M Y') }}</p>
                                <p class="text-base sm:text-xl font-bold text-slate-800 mt-1 sm:mt-2">{{ $booking->flight->destinationAirport->code }}</p>
                                <p class="text-xs sm:text-sm text-slate-600 truncate">{{ $booking->flight->destinationAirport->city }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Passenger Info -->
                <div class="mb-6 sm:mb-8">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-800 mb-3 sm:mb-4">Informasi Penumpang</h2>
                    <div class="bg-slate-50 rounded-xl p-4 sm:p-6">
                        <p class="text-sm sm:text-base text-slate-600 mb-2"><span class="font-semibold">Jumlah Penumpang:</span> {{ $booking->passengers }} orang</p>
                        @if($booking->passenger_details)
                            <div class="mt-4 space-y-2">
                                @foreach($booking->passenger_details as $index => $passenger)
                                    <div class="bg-white rounded-lg p-2 sm:p-3">
                                        <p class="text-sm sm:text-base font-semibold text-slate-800">Penumpang {{ $index + 1 }}</p>
                                        @if(is_array($passenger))
                                            @foreach($passenger as $key => $value)
                                                <p class="text-xs sm:text-sm text-slate-600">{{ ucfirst(str_replace('_', ' ', $key)) }}: {{ $value }}</p>
                                            @endforeach
                                        @else
                                            <p class="text-xs sm:text-sm text-slate-600">{{ $passenger }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Payment Summary -->
                <div class="mb-6 sm:mb-8">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-800 mb-3 sm:mb-4">Ringkasan Pembayaran</h2>
                    <div class="bg-slate-50 rounded-xl p-4 sm:p-6">
                        <div class="space-y-2 sm:space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm sm:text-base text-slate-600">Harga per orang</span>
                                <span class="text-sm sm:text-base text-slate-800">Rp {{ number_format($booking->flight->price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm sm:text-base text-slate-600">Jumlah penumpang</span>
                                <span class="text-sm sm:text-base text-slate-800">{{ $booking->passengers }} orang</span>
                            </div>
                            <div class="border-t pt-2 sm:pt-3 mt-2 sm:mt-3">
                                <div class="flex flex-col sm:flex-row justify-between gap-1 sm:gap-0">
                                    <span class="text-base sm:text-xl font-bold text-slate-800">Total Pembayaran</span>
                                    <span class="text-2xl sm:text-3xl font-bold text-slate-800">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <a href="{{ route('user.checkout.list') }}" class="bg-slate-200 text-slate-800 py-2 sm:py-3 px-4 sm:px-6 rounded-lg hover:bg-slate-300 transition text-center font-medium text-sm sm:text-base">
                        Kembali ke Checkout
                    </a>
                    <form method="POST" action="{{ route('user.booking.cancel', $booking) }}" class="w-full" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 text-white py-2 sm:py-3 px-4 sm:px-6 rounded-lg hover:bg-red-700 transition font-medium text-sm sm:text-base">
                            Batalkan Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
