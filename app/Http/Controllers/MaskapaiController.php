<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Flight;
use App\Models\Airport;
use App\Models\Booking;
use Illuminate\Http\Request;

class MaskapaiController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_flights' => Flight::count(),
            'total_airports' => Airport::count(),
            'active_bookings' => Booking::whereIn('status', ['pending', 'confirmed'])->count(),
        ];

        return view('maskapai.dashboard', compact('stats'));
    }

    // Flight Management (same as admin)
    public function flights()
    {
        $flights = Flight::with(['originAirport', 'destinationAirport'])->latest()->paginate(10);
        return view('maskapai.flights.index', compact('flights'));
    }

    public function createFlight()
    {
        $airports = Airport::all();
        return view('maskapai.flights.create', compact('airports'));
    }

    public function storeFlight(Request $request)
    {
        $request->validate([
            'flight_number' => 'required|unique:flights',
            'origin_airport_id' => 'required|exists:airports,id',
            'destination_airport_id' => 'required|exists:airports,id|different:origin_airport_id',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'price' => 'required|numeric|min:0',
            'total_seats' => 'required|integer|min:1',
            'airline_name' => 'required|string',
            'aircraft_type' => 'nullable|string',
        ]);

        Flight::create([
            'flight_number' => $request->flight_number,
            'origin_airport_id' => $request->origin_airport_id,
            'destination_airport_id' => $request->destination_airport_id,
            'departure_time' => $request->departure_time,
            'arrival_time' => $request->arrival_time,
            'price' => $request->price,
            'available_seats' => $request->total_seats,
            'total_seats' => $request->total_seats,
            'airline_name' => $request->airline_name,
            'aircraft_type' => $request->aircraft_type,
        ]);

        return redirect()->route('maskapai.flights')->with('success', 'Penerbangan berhasil ditambahkan!');
    }

    public function editFlight(Flight $flight)
    {
        $airports = Airport::all();
        return view('maskapai.flights.edit', compact('flight', 'airports'));
    }

    public function updateFlight(Request $request, Flight $flight)
    {
        $request->validate([
            'flight_number' => 'required|unique:flights,flight_number,' . $flight->id,
            'origin_airport_id' => 'required|exists:airports,id',
            'destination_airport_id' => 'required|exists:airports,id|different:origin_airport_id',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'price' => 'required|numeric|min:0',
            'total_seats' => 'required|integer|min:1',
            'airline_name' => 'required|string',
            'aircraft_type' => 'nullable|string',
            'status' => 'required|in:scheduled,delayed,cancelled,completed',
        ]);

        $flight->update($request->all());

        return redirect()->route('maskapai.flights')->with('success', 'Penerbangan berhasil diperbarui!');
    }

    public function deleteFlight(Flight $flight)
    {
        $flight->delete();
        return redirect()->route('maskapai.flights')->with('success', 'Penerbangan berhasil dihapus!');
    }

    // Airport Management
    public function airports()
    {
        $airports = Airport::latest()->paginate(10);
        return view('maskapai.airports.index', compact('airports'));
    }

    public function createAirport()
    {
        return view('maskapai.airports.create');
    }

    public function storeAirport(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:airports|max:10',
            'name' => 'required|string',
            'city' => 'required|string',
            'country' => 'required|string',
            'description' => 'nullable|string',
        ]);

        Airport::create($request->all());

        return redirect()->route('maskapai.airports')->with('success', 'Bandara berhasil ditambahkan!');
    }

    public function editAirport(Airport $airport)
    {
        return view('maskapai.airports.edit', compact('airport'));
    }

    public function updateAirport(Request $request, Airport $airport)
    {
        $request->validate([
            'code' => 'required|max:10|unique:airports,code,' . $airport->id,
            'name' => 'required|string',
            'city' => 'required|string',
            'country' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $airport->update($request->all());

        return redirect()->route('maskapai.airports')->with('success', 'Bandara berhasil diperbarui!');
    }

    public function deleteAirport(Airport $airport)
    {
        $airport->delete();
        return redirect()->route('maskapai.airports')->with('success', 'Bandara berhasil dihapus!');
    }

    // View users (read-only)
    public function users()
    {
        $users = User::latest()->paginate(15);
        return view('maskapai.users.index', compact('users'));
    }

    // History
    public function history()
    {
        $bookings = Booking::with(['user', 'flight.originAirport', 'flight.destinationAirport'])
            ->whereIn('status', ['confirmed', 'cancelled'])
            ->latest()
            ->paginate(20);
        return view('maskapai.history', compact('bookings'));
    }
}
