<!DOCTYPE html>
<html>
<head>
    <title>Print E-Tiket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }
        .ticket {
            max-width: 600px;
            margin: auto;
            border: 2px dashed #333;
            padding: 20px;
        }
        h2 {
            text-align: center;
        }
        .row {
            margin-bottom: 10px;
        }
        .label {
            font-weight: bold;
        }
    </style>
</head>
<body onload="window.print()">

<div class="ticket">

    <h2>E-Tiket Pesawat</h2>

    <div class="row"><span class="label">Kode Booking:</span> {{ $booking->booking_code }}</div>
    <div class="row"><span class="label">Nama:</span> {{ $booking->user->name }}</div>
    <div class="row"><span class="label">Email:</span> {{ $booking->user->email }}</div>

    <hr>

    <div class="row"><span class="label">Maskapai:</span> {{ $booking->flight->airline_name }}</div>
    <div class="row"><span class="label">No Flight:</span> {{ $booking->flight->flight_number }}</div>

    <div class="row">
        <span class="label">Rute:</span>
        {{ $booking->flight->originAirport->code }}
        →
        {{ $booking->flight->destinationAirport->code }}
    </div>

    <div class="row">
        <span class="label">Berangkat:</span>
        {{ $booking->flight->departure_time->format('d M Y H:i') }}
    </div>

    <div class="row">
        <span class="label">Tiba:</span>
        {{ $booking->flight->arrival_time->format('d M Y H:i') }}
    </div>

    <div class="row">
        <span class="label">Penumpang:</span> {{ $booking->passengers }}
    </div>

    <div class="row" style="color:green;">
        <span class="label">Status:</span> {{ strtoupper($booking->status) }}
    </div>

</div>

</body>
</html>