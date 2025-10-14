<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Airport;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Redirect to login if not authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $featuredFlights = Flight::with(['originAirport', 'destinationAirport'])
            ->where('available_seats', '>', 0)
            ->where('status', 'scheduled')
            ->where('departure_time', '>', now())
            ->latest()
            ->take(6)
            ->get();

        $popularDestinations = Airport::withCount('arrivingFlights')
            ->orderBy('arriving_flights_count', 'desc')
            ->take(6)
            ->get();

        return view('home', compact('featuredFlights', 'popularDestinations'));
    }
}
