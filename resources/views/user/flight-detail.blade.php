@extends('layouts.app')

@section('title', 'Detail Penerbangan')

@section('content')
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden card-3d fade-in-up">
            <!-- Header -->
            <div class="bg-gradient-to-br from-slate-600 to-slate-700 p-8 text-white">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">{{ $flight->airline_name }}</h1>
                        <p class="text-slate-200">Nomor Penerbangan: {{ $flight->flight_number }}</p>
                    </div>
                    <div class="text-5xl">✈️</div>
                </div>
                
                <div class="grid grid-cols-3 gap-4 items-center">
                    <div>
                        <p class="text-4xl font-bold">{{ $flight->departure_time->format('H:i') }}</p>
                        <p class="text-slate-200 mt-1">{{ $flight->departure_time->format('d M Y') }}</p>
                        <p class="text-2xl font-bold mt-2">{{ $flight->originAirport->code }}</p>
                        <p class="text-slate-200">{{ $flight->originAirport->city }}</p>
                    </div>
                    
                    <div class="text-center">
                        <p class="text-slate-200 mb-3">{{ $flight->departure_time->diffInHours($flight->arrival_time) }}j {{ $flight->departure_time->diffInMinutes($flight->arrival_time) % 60 }}m</p>
                        <svg class="w-full h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                        <p class="text-slate-200 mt-3">Langsung</p>
                    </div>
                    
                    <div class="text-right">
                        <p class="text-4xl font-bold">{{ $flight->arrival_time->format('H:i') }}</p>
                        <p class="text-slate-200 mt-1">{{ $flight->arrival_time->format('d M Y') }}</p>
                        <p class="text-2xl font-bold mt-2">{{ $flight->destinationAirport->code }}</p>
                        <p class="text-slate-200">{{ $flight->destinationAirport->city }}</p>
                    </div>
                </div>
            </div>

            <!-- Flight Details -->
            <div class="p-8">
                <h2 class="text-2xl font-bold text-slate-800 mb-6">Detail Penerbangan</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="space-y-4">
                        <div class="flex justify-between py-3 border-b">
                            <span class="text-slate-600">Tipe Pesawat</span>
                            <span class="font-semibold text-slate-800">{{ $flight->aircraft_type ?? 'Standard' }}</span>
                        </div>
                        <div class="flex justify-between py-3 border-b">
                            <span class="text-slate-600">Total Kursi</span>
                            <span class="font-semibold text-slate-800">{{ $flight->total_seats }} kursi</span>
                        </div>
                        <div class="flex justify-between py-3 border-b">
                            <span class="text-slate-600">Kursi Tersedia</span>
                            <span class="font-semibold text-slate-800">{{ $flight->available_seats }} kursi</span>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between py-3 border-b">
                            <span class="text-slate-600">Status</span>
                            <span class="font-semibold text-slate-800 capitalize">{{ $flight->status }}</span>
                        </div>
                        <div class="flex justify-between py-3 border-b">
                            <span class="text-slate-600">Harga per Orang</span>
                            <span class="font-semibold text-slate-800">Rp {{ number_format($flight->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Booking Form -->
                <form method="POST" action="{{ route('user.flight.book', $flight) }}" x-data="bookingForm()" class="bg-slate-50 rounded-xl p-6">
                    @csrf
                    
                    <h3 class="text-xl font-bold text-slate-800 mb-4">Informasi Pemesanan</h3>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Jumlah Penumpang</label>
                        <input type="number" name="passengers" min="1" max="{{ $flight->available_seats }}" 
                            x-model="passengers" @input="calculateTotal"
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-slate-700 mb-2">representative passenger data</label>
                        <textarea name="passenger_details[0][name]" placeholder="Nama Lengkap Penumpang" 
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent mb-2" required></textarea>
                        <textarea name="passenger_details[0][id_number]" placeholder="Nomor KTP/Passport" 
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent" required></textarea>
                    </div>

                    <div class="bg-white rounded-lg p-4 mb-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-slate-600">Harga per orang</span>
                            <span class="text-slate-800">Rp {{ number_format($flight->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-slate-600">Jumlah penumpang</span>
                            <span class="text-slate-800" x-text="passengers"></span>
                        </div>
                        <div class="border-t pt-2 mt-2">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-slate-800">Total</span>
                                <span class="text-2xl font-bold text-slate-800" x-text="'Rp ' + formatNumber(total)"></span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-slate-700 text-white py-4 px-6 rounded-lg hover:bg-slate-800 transition btn-3d font-medium text-lg">
                        Lanjut ke Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function bookingForm() {
        return {
            passengers: 1,
            price: {{ $flight->price }},
            total: {{ $flight->price }},
            
            calculateTotal() {
                this.total = this.passengers * this.price;
            },
            
            formatNumber(num) {
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }
        }
    }
</script>
@endsection
