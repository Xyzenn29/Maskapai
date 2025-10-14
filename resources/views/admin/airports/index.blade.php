@extends('layouts.app')

@section('title', 'Kelola Bandara')

@section('content')
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-4xl font-bold text-slate-800 mb-2 fade-in-up">Kelola Bandara</h1>
                <p class="text-slate-600 fade-in-up stagger-1">Tambah, edit, atau hapus bandara</p>
            </div>
            <a href="{{ route('admin.airports.create') }}" class="bg-slate-700 text-white px-6 py-3 rounded-lg hover:bg-slate-800 transition btn-3d font-medium">
                + Tambah Bandara
            </a>
        </div>

        @if($airports->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($airports as $index => $airport)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover-lift fade-in-up stagger-{{ ($index % 6) + 1 }}">
                        <div class="bg-gradient-to-br from-slate-600 to-slate-700 p-6 text-white">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-3xl font-bold">{{ $airport->code }}</h3>
                                <span class="text-2xl">🌍</span>
                            </div>
                            <p class="text-slate-200 text-lg">{{ $airport->city }}</p>
                        </div>
                        <div class="p-6">
                            <h4 class="font-bold text-slate-800 mb-2">{{ $airport->name }}</h4>
                            <p class="text-sm text-slate-600 mb-1">{{ $airport->country }}</p>
                            @if($airport->description)
                                <p class="text-sm text-slate-500 mb-4">{{ $airport->description }}</p>
                            @endif
                            <div class="flex gap-2 pt-4 border-t">
                                <a href="{{ route('admin.airports.edit', $airport) }}" class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition text-center text-sm">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.airports.delete', $airport) }}" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition text-sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">
                {{ $airports->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <p class="text-slate-500">Belum ada bandara</p>
            </div>
        @endif
    </div>
</div>
@endsection
