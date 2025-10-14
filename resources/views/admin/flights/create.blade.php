@extends('layouts.app')

@section('title', 'Tambah Penerbangan')

@section('content')
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-xl p-8 card-3d fade-in-up">
            <h1 class="text-3xl font-bold text-slate-800 mb-6">Tambah Penerbangan Baru</h1>
            
            <form method="POST" action="{{ route('admin.flights.store') }}" class="space-y-6">
                @csrf

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nomor Penerbangan</label>
                        <input type="text" name="flight_number" value="{{ old('flight_number') }}" required
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent"
                            placeholder="GA123">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nama Maskapai</label>
                        <input type="text" name="airline_name" value="{{ old('airline_name') }}" required
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent"
                            placeholder="Garuda Indonesia">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Bandara Asal</label>
                        <select name="origin_airport_id" required
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent">
                            <option value="">Pilih Bandara</option>
                            @foreach($airports as $airport)
                                <option value="{{ $airport->id }}" {{ old('origin_airport_id') == $airport->id ? 'selected' : '' }}>
                                    {{ $airport->code }} - {{ $airport->city }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Bandara Tujuan</label>
                        <select name="destination_airport_id" required
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent">
                            <option value="">Pilih Bandara</option>
                            @foreach($airports as $airport)
                                <option value="{{ $airport->id }}" {{ old('destination_airport_id') == $airport->id ? 'selected' : '' }}>
                                    {{ $airport->code }} - {{ $airport->city }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Waktu Keberangkatan</label>
                        <input type="datetime-local" name="departure_time" value="{{ old('departure_time') }}" required
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Waktu Kedatangan</label>
                        <input type="datetime-local" name="arrival_time" value="{{ old('arrival_time') }}" required
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price') }}" required min="0" step="0.01"
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent"
                            placeholder="1000000">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Total Kursi</label>
                        <input type="number" name="total_seats" value="{{ old('total_seats') }}" required min="1"
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent"
                            placeholder="180">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Tipe Pesawat</label>
                        <input type="text" name="aircraft_type" value="{{ old('aircraft_type') }}"
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent"
                            placeholder="Boeing 737">
                    </div>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="flex-1 bg-slate-700 text-white py-3 px-6 rounded-lg hover:bg-slate-800 transition btn-3d font-medium">
                        Simpan Penerbangan
                    </button>
                    <a href="{{ route('admin.flights') }}" class="flex-1 bg-slate-200 text-slate-800 py-3 px-6 rounded-lg hover:bg-slate-300 transition text-center font-medium">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
