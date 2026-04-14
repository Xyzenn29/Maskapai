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
        $flights = Flight::with(['originAirport', 'destinationAirport'])
            ->where('available_seats', '>', 0)
            ->where('status', 'scheduled')
            ->where('departure_time', '>', now())
            ->latest('departure_time')
            ->paginate(12);

        return view('user.dashboard', compact('flights'));
    }

    public function checkoutList()
{
    $user = auth()->user();

    $bookings = $user->bookings()
        ->with(['flight.originAirport', 'flight.destinationAirport'])
        ->whereIn('status', ['pending', 'confirmed']) // ✅ FIX DI SINI
        ->latest()
        ->paginate(10);

    return view('user.checkout-list', compact('bookings'));
}

public function searchFlights(Request $request)
{
    $query = Flight::with(['originAirport', 'destinationAirport']);

    // FILTER ASAL
    if ($request->filled('origin')) {
        $query->whereHas('originAirport', function ($q) use ($request) {
            $q->where('city', 'like', '%' . $request->origin . '%')
              ->orWhere('code', 'like', '%' . $request->origin . '%');
        });
    }

    // FILTER TUJUAN
    if ($request->filled('destination')) {
        $query->whereHas('destinationAirport', function ($q) use ($request) {
            $q->where('city', 'like', '%' . $request->destination . '%')
              ->orWhere('code', 'like', '%' . $request->destination . '%');
        });
    }

    // FILTER TANGGAL
    if ($request->filled('date')) {
        $query->whereDate('departure_time', $request->date);
    }

    $flights = $query->orderBy('departure_time', 'asc')->paginate(10);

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
        'passenger_details' => 'required',
    ]);

    DB::beginTransaction();

    try {

        // cek ulang seat di dalam transaction
        $flight = Flight::lockForUpdate()->find($flight->id);

        if ($flight->available_seats < $request->passengers) {
            return back()->with('error', 'Kursi tidak tersedia!');
        }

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

        return redirect()->route('user.checkout', $booking)
            ->with('success', 'Pemesanan berhasil!');

    } catch (\Exception $e) {
        DB::rollback();

        return back()->with('error', $e->getMessage());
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

            $booking->update([
                'status' => 'cancelled'
            ]);

            DB::commit();

            return redirect()->route('user.dashboard')
                ->with('success', 'Pemesanan berhasil dibatalkan.');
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
        ->whereIn('status', ['paid', 'cancelled']) // ✅ FIX INI
        ->latest()
        ->paginate(15);

    return view('user.history', compact('bookings'));
}

    public function payment($booking)
{
    $booking = Booking::with('flight')->findOrFail($booking);

    // sekarang sudah OBJECT, aman dipakai
    if ($booking->status !== 'confirmed') {
        return back()->with('error', 'Menunggu konfirmasi admin sebelum pembayaran');
    }

    return view('user.payment', compact('booking'));
}

    // ✅ FIX PAYMENT FINAL (AMAN ENUM)
    public function processPayment(Request $request, $booking)
    {
        $booking = Booking::with('flight')->findOrFail($booking);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'payer_name' => 'required|string|max:255',
            'payment_method' => 'required|string',
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        DB::beginTransaction();

        try {
            $file = $request->file('payment_proof')->store('payments', 'public');

            // ✅ FIX: pakai status yang VALID di ENUM kamu
            $booking->update([
                'status' => 'paid', // 🔥 INI WAJIB
                'payer_name' => $request->payer_name,
                'payment_method' => $request->payment_method,
                'payment_proof' => $file
            ]);

            DB::commit();

            return redirect()->route('user.history')
                ->with('success', 'Pembayaran berhasil dikirim dan menunggu verifikasi admin');

        } catch (\Exception $e) {
            DB::rollback();

            return back()->with('error', 'Pembayaran gagal: ' . $e->getMessage());
        }
    }

    public function ticket($booking)
{
    $booking = \App\Models\Booking::with(['flight', 'user'])->findOrFail($booking);

    // hanya boleh lihat jika sudah paid
    if ($booking->status !== 'paid') {
        return back()->with('error', 'Tiket hanya tersedia setelah pembayaran selesai.');
    }

    return view('user.ticket', compact('booking'));
}

public function printTicket($booking)
{
    $booking = \App\Models\Booking::with(['flight', 'user'])->findOrFail($booking);

    if ($booking->status !== 'paid') {
        return back()->with('error', 'Tidak bisa print sebelum pembayaran selesai.');
    }

    return view('user.ticket-print', compact('booking'));
}
}