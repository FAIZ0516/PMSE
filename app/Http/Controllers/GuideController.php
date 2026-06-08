<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\GuideProfile;
use App\Models\Calendar;
use App\Models\Booking;
use App\Models\CommissionAgreement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuideController extends Controller
{
    // Public Directory Search & Filter (EQ-01)
    public function directory(Request $request)
    {
        $query = User::where('role', 'guide')->with(['guideProfile', 'reviews']);

        // Filter by location
        if ($request->filled('location')) {
            $query->whereHas('guideProfile', function ($q) use ($request) {
                $q->where('location', 'like', '%' . $request->location . '%');
            });
        }

        // Filter by language
        if ($request->filled('language')) {
            $query->whereHas('guideProfile', function ($q) use ($request) {
                $q->where('languages', 'like', '%' . $request->language . '%');
            });
        }

        // Filter by niche
        if ($request->filled('niche')) {
            $query->whereHas('guideProfile', function ($q) use ($request) {
                $q->where('niches', 'like', '%' . $request->niche . '%');
            });
        }

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $guides = $query->get()->map(function ($guide) {
            // Calculate average rating
            $avgRating = 0;
            if ($guide->reviews->count() > 0) {
                $avgRating = $guide->reviews->avg(function ($r) {
                    return ($r->rating_service + $r->rating_friendliness + $r->rating_depth) / 3;
                });
            }
            $guide->average_rating = round($avgRating, 1);
            return $guide;
        });

        // Unique values for filter dropdowns
        $locations = GuideProfile::distinct()->pluck('location')->filter()->values();
        $allNiches = ['Food', 'Nature', 'History', 'City Tours', 'Culture', 'Adventure'];
        $allLanguages = ['Malay', 'English', 'Mandarin', 'Hokkien', 'Tamil'];

        return view('directory.index', compact('guides', 'locations', 'allNiches', 'allLanguages'));
    }

    // Public Profile Summary Lookup (EQ-02)
    public function showProfile($id)
    {
        $guide = User::where('role', 'guide')
            ->where('id', $id)
            ->with(['guideProfile', 'reviews.traveler', 'calendars'])
            ->firstOrFail();

        // Calculate average ratings
        $avgService = $guide->reviews->avg('rating_service') ?? 0;
        $avgFriendliness = $guide->reviews->avg('rating_friendliness') ?? 0;
        $avgDepth = $guide->reviews->avg('rating_depth') ?? 0;
        $avgTotal = ($avgService + $avgFriendliness + $avgDepth) / 3;

        $ratings = [
            'service' => round($avgService, 1),
            'friendliness' => round($avgFriendliness, 1),
            'depth' => round($avgDepth, 1),
            'total' => round($avgTotal, 1),
            'count' => $guide->reviews->count()
        ];

        // Available calendar dates for booking widget
        $availableDates = $guide->calendars()
            ->where('status', 'available')
            ->where('date', '>=', now()->toDateString())
            ->pluck('date');

        // Check if traveler is logged in and has any active agreements with guide via agents
        $agreements = [];
        if (Auth::check() && Auth::user()->role === 'traveler') {
            // Find active agreements involving this guide
            $agreements = CommissionAgreement::where('guide_id', $guide->id)
                ->where('status', 'active')
                ->with('agent')
                ->get();
        }

        return view('directory.profile', compact('guide', 'ratings', 'availableDates', 'agreements'));
    }

    // Guide Dashboard: Home / Bookkeeping & Net Profit Analytics (EO-02)
    public function dashboard()
    {
        $guide = Auth::user();
        
        // Fetch all bookings for this guide
        $bookings = Booking::where('guide_id', $guide->id)
            ->with(['traveler', 'agreement.agent'])
            ->orderBy('tour_date', 'desc')
            ->get();

        // Analytical Calculations (EO-02)
        $completedBookings = $bookings->where('status', 'completed');
        $cancelledBookings = $bookings->where('status', 'cancelled');

        // Gross Earnings
        // Includes full total_price for completed tours and cancellation_payouts (50% deposits) for cancelled tours
        $completedEarnings = $completedBookings->sum('total_price');
        $cancellationPayouts = $cancelledBookings->sum('cancellation_payout');
        $grossEarnings = $completedEarnings + $cancellationPayouts;

        // Platform Commission Deductions: flat 10% on gross bookings
        $platformCommissionRate = 0.10;
        $platformDeductions = $grossEarnings * $platformCommissionRate;

        // Operational Travel Costs: flat 15% estimated or custom calculated base on destination
        // For completed tours, cross-border tours have higher costs, local has smaller
        $travelCosts = $completedBookings->sum(function($b) {
            return $b->destination !== 'Local' ? 120.00 : 40.00;
        });

        // Net Profits
        $netProfit = $grossEarnings - $platformDeductions - $travelCosts;

        // Split details check if bookings are through travel agents
        $agentCommissionsPaid = $completedBookings->sum(function($b) {
            if ($b->agreement_id) {
                // Agent gets their package_split_percentage cut of the base tour price
                return ($b->base_price) * ($b->agreement->package_split_percentage / 100);
            }
            return 0;
        });

        $netProfit -= $agentCommissionsPaid;

        return view('guide.dashboard', compact(
            'bookings',
            'grossEarnings',
            'platformDeductions',
            'travelCosts',
            'agentCommissionsPaid',
            'netProfit',
            'completedBookings',
            'cancelledBookings'
        ));
    }

    // Guide Dashboard: Profile editing & MOTAC Verification (EI-01 / EIF-01)
    public function editProfile()
    {
        $profile = Auth::user()->guideProfile;
        return view('guide.profile', compact('profile'));
    }

    public function updateProfile(Request $request)
    {
        $profile = Auth::user()->guideProfile;

        $request->validate([
            'bio' => 'required|string',
            'license_number' => 'required|string',
            'base_daily_rate' => 'required|numeric|min:0',
            'hourly_overtime_rate' => 'required|numeric|min:0',
            'location' => 'required|string',
            'languages' => 'required|array',
            'niches' => 'required|array',
        ]);

        $profile->update([
            'bio' => $request->bio,
            'license_number' => $request->license_number,
            'base_daily_rate' => $request->base_daily_rate,
            'hourly_overtime_rate' => $request->hourly_overtime_rate,
            'location' => $request->location,
            'languages' => $request->languages,
            'niches' => $request->niches,
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    // Simulated MOTAC API connection (EIF-01)
    public function verifyMotac(Request $request)
    {
        $profile = Auth::user()->guideProfile;
        
        if (empty($profile->license_number)) {
            return redirect()->back()->withErrors(['license_number' => 'Please input your license number first.']);
        }

        // Simulate MOTAC Verification API logic
        // Any license starting with "MOTAC-" or containing numbers is validated for demonstration
        if (str_contains(strtoupper($profile->license_number), 'MOTAC')) {
            $profile->update([
                'motac_verified' => true,
                'verified_badge' => true
            ]);
            return redirect()->back()->with('success', 'Licensing verification succeeded! Active status retrieved from Ministry of Tourism database. Badge awarded.');
        } else {
            return redirect()->back()->withErrors(['license_number' => 'Licensing status validation failed. Ensure license starts with "MOTAC-TG-".']);
        }
    }

    // Guide Dashboard: Calendar Shift block configuration (EI-02)
    public function viewCalendar()
    {
        $guide = Auth::user();
        
        // Fetch existing calendar configurations
        $calendarDates = Calendar::where('guide_id', $guide->id)
            ->orderBy('date', 'asc')
            ->get();

        return view('guide.calendar', compact('calendarDates'));
    }

    public function toggleCalendarDay(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required|string|in:available,blocked'
        ]);

        $guide = Auth::user();

        // Check if date is booked (cannot change status of booked days)
        $existing = Calendar::where('guide_id', $guide->id)->where('date', $request->date)->first();
        if ($existing && $existing->status === 'booked') {
            return redirect()->back()->withErrors(['date' => 'Cannot change status of a date that has a confirmed booking.']);
        }

        Calendar::updateOrCreate(
            ['guide_id' => $guide->id, 'date' => $request->date],
            ['status' => $request->status]
        );

        return redirect()->back()->with('success', 'Date scheduling configuration updated.');
    }
}
