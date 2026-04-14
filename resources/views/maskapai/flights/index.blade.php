@extends('layouts.app')
@section('title', 'Kelola Penerbangan')
@section('content')
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold text-slate-800 fade-in-up">Kelola Penerbangan</h1>
            <a href="{{ route('maskapai.flights.create') }}" class="bg-slate-700 text-white px-6 py-3 rounded-lg hover:bg-slate-800 transition btn-3d font-medium">+ Tambah Penerbangan</a>
        </div>
        @if($flights->count() > 0)
            <div class="bg-white rounded-xl shadow-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">No. Penerbangan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Rute</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Harga</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Kursi</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-200">
                        @foreach($flights as $flight)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4"><div class="text-sm font-medium text-slate-900">{{ $flight->flight_number }}</div><div class="text-sm text-slate-500">{{ $flight->airline_name }}</div></td>
                                <td class="px-6 py-4"><div class="text-sm">{{ $flight->originAirport->code }} → {{ $flight->destinationAirport->code }}</div></td>
                                <td class="px-6 py-4 text-sm">{{ $flight->departure_time->format('d M Y, H:i') }}</td>
                                <td class="px-6 py-4 text-sm">Rp {{ number_format($flight->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-sm">{{ $flight->available_seats }}/{{ $flight->total_seats }}</td>
                                <td class="px-6 py-4 text-right text-sm"><a href="{{ route('maskapai.flights.edit', $flight) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a><form method="POST" action="{{ route('maskapai.flights.delete', $flight) }}" class="inline" onsubmit="return confirm('Yakin?')">@csrf @method('DELETE')<button type="submit" class="text-red-600 hover:text-red-900">Hapus</button></form></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $flights->links() }}</div>
        @else
            <div class="bg-white rounded-xl shadow-lg p-12 text-center"><p class="text-slate-500">Belum ada penerbangan</p></div>
        @endif
    </div>
</div>
@endsection
