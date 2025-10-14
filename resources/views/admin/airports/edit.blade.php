@extends('layouts.app')

@section('title', 'Edit Bandara')

@section('content')
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-12">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-xl p-8 card-3d fade-in-up">
            <h1 class="text-3xl font-bold text-slate-800 mb-6">Edit Bandara</h1>
            
            <form method="POST" action="{{ route('admin.airports.update', $airport) }}" class="space-y-6">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Kode Bandara</label>
                    <input type="text" name="code" value="{{ old('code', $airport->code) }}" required maxlength="10"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nama Bandara</label>
                    <input type="text" name="name" value="{{ old('name', $airport->name) }}" required
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Kota</label>
                    <input type="text" name="city" value="{{ old('city', $airport->city) }}" required
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Negara</label>
                    <input type="text" name="country" value="{{ old('country', $airport->country) }}" required
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Deskripsi (Opsional)</label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-transparent">{{ old('description', $airport->description) }}</textarea>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="flex-1 bg-slate-700 text-white py-3 px-6 rounded-lg hover:bg-slate-800 transition btn-3d font-medium">
                        Update Bandara
                    </button>
                    <a href="{{ route('admin.airports') }}" class="flex-1 bg-slate-200 text-slate-800 py-3 px-6 rounded-lg hover:bg-slate-300 transition text-center font-medium">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
