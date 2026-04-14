@extends('layouts.app')

@section('title', 'Kelola Penerbangan')

@section('content')
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-4xl font-bold text-slate-800 mb-2 fade-in-up">Kelola Penerbangan</h1>
                <p class="text-slate-600 fade-in-up stagger-1">Tambah, edit, atau hapus penerbangan</p>
            </div>
            <a href="{{ route('admin.flights.create') }}" class="bg-slate-700 text-white px-6 py-3 rounded-lg hover:bg-slate-800 transition btn-3d font-medium">
                + Tambah Penerbangan
            </a>
        </div>

        @if($flights->count() > 0)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">No. Penerbangan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Rute</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Harga</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kursi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-200">
                        @foreach($flights as $flight)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-slate-900">{{ $flight->flight_number }}</div>
                                    <div class="text-sm text-slate-500">{{ $flight->airline_name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-slate-900">{{ $flight->originAirport->code }} → {{ $flight->destinationAirport->code }}</div>
                                    <div class="text-xs text-slate-500">{{ $flight->originAirport->city }} → {{ $flight->destinationAirport->city }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-slate-900">{{ $flight->departure_time->format('d M Y') }}</div>
                                    <div class="text-xs text-slate-500">{{ $flight->departure_time->format('H:i') }} - {{ $flight->arrival_time->format('H:i') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">
                                    Rp {{ number_format($flight->price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">
                                    {{ $flight->available_seats }}/{{ $flight->total_seats }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($flight->status == 'scheduled') bg-green-100 text-green-800
                                        @elseif($flight->status == 'delayed') bg-yellow-100 text-yellow-800
                                        @elseif($flight->status == 'cancelled') bg-red-100 text-red-800
                                        @else bg-blue-100 text-blue-800
                                        @endif">
                                        {{ ucfirst($flight->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('admin.flights.edit', $flight) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                    <form method="POST" action="{{ route('admin.flights.delete', $flight) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                {{ $flights->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <p class="text-slate-500">Belum ada penerbangan</p>
            </div>
        @endif
    </div>
</div>
@endsection
