<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class TravelerController extends Controller
{
    public function dashboard()
    {
        $bookings = Booking::where('traveler_id', Auth::id())
            ->with(['guide.guideProfile', 'review'])
            ->orderBy('tour_date', 'desc')
            ->get();

        return view('traveler.dashboard', compact('bookings'));
    }
}
