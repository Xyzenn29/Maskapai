@extends('layouts.app')

@section('title', 'Kelola Pemesanan')

@section('content')
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold text-slate-800 mb-8 fade-in-up">Kelola Pemesanan</h1>

        @if($bookings->count() > 0)
            <div class="space-y-4">
                @foreach($bookings as $booking)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover-lift">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <p class="font-bold text-slate-800">{{ $booking->booking_code }}</p>
                                    <p class="text-sm text-slate-500">{{ $booking->user->name }} - {{ $booking->user->email }}</p>
                                </div>

                                <span class="px-3 py-1 rounded-full text-sm font-medium
                                    @if($booking->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($booking->status == 'paid') bg-blue-100 text-blue-800
                                    @elseif($booking->status == 'verified') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>

                            <div class="bg-slate-50 rounded-lg p-4 mb-4">
                                <div class="grid grid-cols-3 gap-4 items-center">
                                    <div>
                                        <p class="text-xl font-bold text-slate-800">{{ $booking->flight->departure_time->format('H:i') }}</p>
                                        <p class="text-sm text-slate-500">{{ $booking->flight->departure_time->format('d M Y') }}</p>
                                        <p class="font-semibold text-slate-700 mt-1">{{ $booking->flight->originAirport->code }}</p>
                                    </div>

                                    <div class="text-center">
                                        <p class="text-xs text-slate-500">{{ $booking->flight->airline_name }}</p>
                                        <svg class="w-full h-6 text-slate-400 my-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                        </svg>
                                        <p class="text-xs text-slate-500">{{ $booking->flight->flight_number }}</p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-xl font-bold text-slate-800">{{ $booking->flight->arrival_time->format('H:i') }}</p>
                                        <p class="text-sm text-slate-500">{{ $booking->flight->arrival_time->format('d M Y') }}</p>
                                        <p class="font-semibold text-slate-700 mt-1">{{ $booking->flight->destinationAirport->code }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-slate-600 text-sm">{{ $booking->passengers }} Penumpang</p>
                                    <p class="text-xl font-bold text-slate-800">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                                </div>

                                <div class="flex gap-2">

                                    {{-- LIHAT BUKTI --}}
                                    @if($booking->payment_proof)
                                        <a href="{{ asset('storage/'.$booking->payment_proof) }}"
                                           target="_blank"
                                           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                                            Lihat Bukti
                                        </a>
                                    @endif

                                    {{-- KONFIRM / CANCEL --}}
                                    @if($booking->status == 'paid' && $booking->payment_proof)
                                    <form method="POST" action="{{ route('admin.bookings.confirm', $booking) }}">
                                        @csrf
                                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition text-sm">
                                            Konfirmasi (Selesai)
                                        </button>
                                    </form>

                                        <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}">
                                            @csrf
                                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm">
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif

                                </div>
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
                <p class="text-slate-500">Belum ada pemesanan</p>
            </div>
        @endif
    </div>
</div>
@endsection