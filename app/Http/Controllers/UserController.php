<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $bookings = $user->bookings()->with(['flight.originAirport', 'flight.destinationAirport'])
            ->latest()
            ->paginate(10);

        return view('user.dashboard', compact('bookings'));
    }

    public function searchFlights(Request $request)
    {
        $query = Flight::with(['originAirport', 'destinationAirport'])
            ->where('available_seats', '>', 0)
            ->where('status', 'scheduled')
            ->where('departure_time', '>', now());

        if ($request->filled('origin')) {
            $query->whereHas('originAirport', function($q) use ($request) {
                $q->where('city', 'like', '%' . $request->origin . '%')
                  ->orWhere('code', 'like', '%' . $request->origin . '%');
            });
        }

        if ($request->filled('destination')) {
            $query->whereHas('destinationAirport', function($q) use ($request) {
                $q->where('city', 'like', '%' . $request->destination . '%')
                  ->orWhere('code', 'like', '%' . $request->destination . '%');
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('departure_time', $request->date);
        }

        $flights = $query->paginate(12);

        return view('user.search', compact('flights'));
    }

    public function showFlight(Flight $flight)
    {
        $flight->load(['originAirport', 'destinationAirport']);
        return view('user.flight-detail', compact('flight'));
    }

    public function bookFlight(Request $request, Flight $flight)
    {
        $request->validate([
            'passengers' => 'required|integer|min:1|max:' . $flight->available_seats,
            'passenger_details' => 'required|array',
        ]);

        if ($flight->available_seats < $request->passengers) {
            return back()->with('error', 'Kursi tidak tersedia!');
        }

        DB::beginTransaction();
        try {
            $booking = Booking::create([
                'booking_code' => Booking::generateBookingCode(),
                'user_id' => auth()->id(),
                'flight_id' => $flight->id,
                'passengers' => $request->passengers,
                'total_price' => $flight->price * $request->passengers,
                'status' => 'pending',
                'passenger_details' => $request->passenger_details,
            ]);

            $flight->available_seats -= $request->passengers;
            $flight->save();

            DB::commit();

            return redirect()->route('user.checkout', $booking)->with('success', 'Pemesanan berhasil!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    public function checkout(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $booking->load(['flight.originAirport', 'flight.destinationAirport']);
        return view('user.checkout', compact('booking'));
    }

    public function cancelBooking(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Pemesanan tidak dapat dibatalkan.');
        }

        DB::beginTransaction();
        try {
            $flight = $booking->flight;
            $flight->available_seats += $booking->passengers;
            $flight->save();

            $booking->update(['status' => 'cancelled']);

            DB::commit();

            return redirect()->route('user.dashboard')->with('success', 'Pemesanan berhasil dibatalkan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    public function history()
    {
        $user = auth()->user();
        $bookings = $user->bookings()
            ->with(['flight.originAirport', 'flight.destinationAirport'])
            ->whereIn('status', ['confirmed', 'cancelled'])
            ->latest()
            ->paginate(15);

        return view('user.history', compact('bookings'));
    }
}
