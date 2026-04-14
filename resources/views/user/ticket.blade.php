@extends('layouts.app')

@section('title', 'E-Tiket')

@section('content')
<div class="bg-slate-100 min-h-screen py-10">
    <div class="max-w-2xl mx-auto bg-white shadow-xl rounded-xl p-8">

        <h1 class="text-2xl font-bold text-center mb-6">E-Tiket Pesawat</h1>

        <div class="border rounded-lg p-5 space-y-3">

            <p><b>Kode Booking:</b> {{ $booking->booking_code }}</p>
            <p><b>Nama Penumpang:</b> {{ $booking->user->name }}</p>
            <p><b>Email:</b> {{ $booking->user->email }}</p>

            <hr>

            <p><b>Maskapai:</b> {{ $booking->flight->airline_name }}</p>
            <p><b>Flight:</b> {{ $booking->flight->flight_number }}</p>

            <p>
                <b>Rute:</b>
                {{ $booking->flight->originAirport->code }}
                →
                {{ $booking->flight->destinationAirport->code }}
            </p>

            <p>
                <b>Waktu Berangkat:</b>
                {{ $booking->flight->departure_time->format('d M Y H:i') }}
            </p>

            <p>
                <b>Waktu Tiba:</b>
                {{ $booking->flight->arrival_time->format('d M Y H:i') }}
            </p>

            <p><b>Jumlah Penumpang:</b> {{ $booking->passengers }}</p>

            <p class="text-green-600 font-bold">
                <b>Status:</b> {{ strtoupper($booking->status) }}
            </p>

        </div>

        <div class="mt-6 flex gap-3 justify-center">

            <button onclick="window.print()"
                class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700">
                Print Tiket
            </button>

            <a href="{{ url()->previous() }}"
               class="bg-gray-500 text-white px-5 py-2 rounded-lg hover:bg-gray-600">
                Kembali
            </a>

        </div>

    </div>
</div>
@endsection