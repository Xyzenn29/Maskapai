<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Flight;
use App\Models\Airport;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_flights' => Flight::count(),
            'total_airports' => Airport::count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    // Flight Management
    public function flights()
    {
        $flights = Flight::with(['originAirport', 'destinationAirport'])->latest()->paginate(10);
        return view('admin.flights.index', compact('flights'));
    }

    public function createFlight()
    {
        $airports = Airport::all();
        return view('admin.flights.create', compact('airports'));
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

        return redirect()->route('admin.flights')->with('success', 'Flight created successfully!');
    }

    public function editFlight(Flight $flight)
    {
        $airports = Airport::all();
        return view('admin.flights.edit', compact('flight', 'airports'));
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

        return redirect()->route('admin.flights')->with('success', 'Flight updated successfully!');
    }

    public function deleteFlight(Flight $flight)
    {
        $flight->delete();
        return redirect()->route('admin.flights')->with('success', 'Flight deleted successfully!');
    }

    // Airport Management
    public function airports()
    {
        $airports = Airport::latest()->paginate(10);
        return view('admin.airports.index', compact('airports'));
    }

    public function createAirport()
    {
        return view('admin.airports.create');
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

        return redirect()->route('admin.airports')->with('success', 'Airport created successfully!');
    }

    public function editAirport(Airport $airport)
    {
        return view('admin.airports.edit', compact('airport'));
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

        return redirect()->route('admin.airports')->with('success', 'Airport updated successfully!');
    }

    public function deleteAirport(Airport $airport)
    {
        $airport->delete();
        return redirect()->route('admin.airports')->with('success', 'Airport deleted successfully!');
    }

    // User Management
    public function users()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,maskapai,user',
            'phone' => 'nullable|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.users')->with('success', 'User created successfully!');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,maskapai,user',
            'phone' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'email', 'role', 'phone']);

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users')->with('success', 'User updated successfully!');
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully!');
    }

    // Booking Management
    public function bookings()
    {
        $bookings = Booking::with(['user', 'flight.originAirport', 'flight.destinationAirport'])
            ->latest()
            ->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    // ✅ FIXED: CONFIRM BOOKING (jadi DONE)
    public function confirmBooking(Booking $booking)
{
    // hanya boleh konfirmasi kalau sudah bayar
    if ($booking->status !== 'paid') {
        return back()->with('error', 'Booking harus sudah dibayar dulu');
    }

    $booking->update([
        'status' => 'done'
    ]);

    return back()->with('success', 'Booking selesai (done)');
}

    public function cancelBooking(Booking $booking)
    {
        $flight = $booking->flight;

        if ($booking->status !== 'cancelled') {
            $flight->available_seats += $booking->passengers;
            $flight->save();
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('admin.bookings')->with('success', 'Booking cancelled successfully!');
    }

    // ✅ FIXED: HISTORY (include done)
    public function history()
    {
        $bookings = Booking::with(['user', 'flight'])
            ->whereIn('status', ['paid', 'done'])
            ->latest()
            ->paginate(10);

        return view('admin.history', compact('bookings'));
    }
}