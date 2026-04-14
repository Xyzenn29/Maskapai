@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-slate-800 mb-2 fade-in-up">Dashboard Admin</h1>
            <p class="text-slate-600 fade-in-up stagger-1">Kelola sistem maskapai penerbangan</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6 hover-lift fade-in-up stagger-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-slate-800 mb-1">{{ $stats['total_users'] }}</p>
                <p class="text-slate-600 text-sm">Total Pengguna</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 hover-lift fade-in-up stagger-2">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-slate-800 mb-1">{{ $stats['total_flights'] }}</p>
                <p class="text-slate-600 text-sm">Total Penerbangan</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 hover-lift fade-in-up stagger-3">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-slate-800 mb-1">{{ $stats['total_bookings'] }}</p>
                <p class="text-slate-600 text-sm">Total Pemesanan</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 hover-lift fade-in-up stagger-4">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-slate-800 mb-1">{{ $stats['pending_bookings'] }}</p>
                <p class="text-slate-600 text-sm">Menunggu Konfirmasi</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <a href="{{ route('admin.flights') }}" class="bg-white rounded-xl shadow-lg p-6 hover-lift text-center group">
                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-slate-200 transition floating">
                    <svg class="w-8 h-8 text-slate-700" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Kelola Penerbangan</h3>
                <p class="text-slate-600">Tambah, edit, atau hapus penerbangan</p>
            </a>

            <a href="{{ route('admin.airports') }}" class="bg-white rounded-xl shadow-lg p-6 hover-lift text-center group">
                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-slate-200 transition floating" style="animation-delay: 0.3s;">
                    <svg class="w-8 h-8 text-slate-700" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Kelola Bandara</h3>
                <p class="text-slate-600">Tambah, edit, atau hapus bandara</p>
            </a>

            <!-- 🔥 INI YANG SUDAH DIPERBAIKI -->
            <a href="{{ route('admin.bookings') }}" class="bg-white rounded-xl shadow-lg p-6 hover-lift text-center group">
                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-slate-200 transition floating" style="animation-delay: 0.6s;">
                    <svg class="w-8 h-8 text-slate-700" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm9.707 5.707a1 1 0 00-1.414-1.414L9 12.586l-1.293-1.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>

                <h3 class="text-xl font-bold text-slate-800 mb-2">Konfirmasi Pesanan</h3>
                <p class="text-slate-600">Kelola dan verifikasi bukti pembayaran</p>

                <!-- ✅ BUTTON BARU -->
                <div class="mt-4">
                    <span class="inline-block bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-green-700 transition">
                        Lihat & Verifikasi Pembayaran
                    </span>
                </div>

            </a>

        </div>
    </div>
</div>
@endsection