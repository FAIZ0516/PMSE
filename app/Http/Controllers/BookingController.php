<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\GuideProfile;
use App\Models\Calendar;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Secure Booking Request Submission (EI-04 / EO-01)
    public function createBooking(Request $request)
    {
        $request->validate([
            'guide_id' => 'required|exists:users,id',
            'tour_date' => 'required|date|after_or_equal:today',
            'hours' => 'required|integer|min:1|max:24',
            'party_size' => 'required|integer|min:1|max:50',
            'destination' => 'required|string|in:Local,Singapore,Thailand',
            'agreement_id' => 'nullable|exists:commission_agreements,id',
        ]);

        $guide = User::findOrFail($request->guide_id);
        $profile = $guide->guideProfile;

        // 1. Prevent Overlaps & Double-Bookings (EI-02 Verification)
        $calendarDay = Calendar::where('guide_id', $guide->id)
            ->where('date', $request->tour_date)
            ->first();

        if ($calendarDay && in_array($calendarDay->status, ['blocked', 'booked'])) {
            return redirect()->back()->withErrors(['tour_date' => 'This guide is not available on the selected date. Check their calendar schedule.']);
        }

        // 2. Dynamic Price Breakdown Display (EO-01 calculation logic)
        $basePrice = $profile->base_daily_rate; // Covers standard 8-hour shift
        
        // Overtime Calculation: hours exceeding 8
        $overtimeHours = max(0, $request->hours - 8);
        $overtimePrice = $overtimeHours * $profile->hourly_overtime_rate;

        // Cross-Border destination surcharges
        $crossBorderSurcharge = 0.00;
        if ($request->destination === 'Singapore' || $request->destination === 'Thailand') {
            $crossBorderSurcharge = 150.00; // Flat RM150 international transit surcharge
        }

        // Party Size limits adjustment: standard daily rate covers up to 4 people.
        // Each additional tourist adds RM 25.00 flat surcharge.
        $partySizeExcess = max(0, $request->party_size - 4);
        $partySizeSurcharge = $partySizeExcess * 25.00;

        // Total Pricing invoice sum
        $totalPrice = $basePrice + $overtimePrice + $crossBorderSurcharge + $partySizeSurcharge;

        // Upfront 50% Baseline Deposit rule calculation
        $depositPaid = $totalPrice * 0.50;

        // Save new booking record in relational table (ILF-03)
        $booking = Booking::create([
            'traveler_id' => Auth::id(),
            'guide_id' => $guide->id,
            'agreement_id' => $request->agreement_id,
            'tour_date' => $request->tour_date,
            'hours' => $request->hours,
            'party_size' => $request->party_size,
            'destination' => $request->destination,
            'status' => 'pending',
            'base_price' => $basePrice + $partySizeSurcharge, // base plus size adjustment
            'overtime_price' => $overtimePrice,
            'cross_border_surcharge' => $crossBorderSurcharge,
            'total_price' => $totalPrice,
            'deposit_paid' => $depositPaid,
            'cancellation_payout' => 0.00,
            'payment_status' => 'unpaid',
        ]);

        // Temporarily hold calendar date
        Calendar::updateOrCreate(
            ['guide_id' => $guide->id, 'date' => $request->tour_date],
            ['status' => 'booked']
        );

        return redirect()->route('traveler.dashboard')->with('success', 'Booking requested successfully! Please complete deposit payment.');
    }

    // Simulated Checkout payment gateway (EIF-02)
    public function checkoutPayment($id)
    {
        $booking = Booking::where('id', $id)->where('traveler_id', Auth::id())->firstOrFail();
        return view('booking.checkout', compact('booking'));
    }

    public function processPayment(Request $request, $id)
    {
        $booking = Booking::where('id', $id)->where('traveler_id', Auth::id())->firstOrFail();

        $request->validate([
            'payment_method' => 'required|string|in:tng,bank_transfer',
            'account_number' => 'required|string',
        ]);

        // Simulate successful check clearance of e-wallet integration
        $booking->update([
            'status' => 'confirmed',
            'payment_status' => 'deposit_paid',
        ]);

        return redirect()->route('traveler.dashboard')->with('success', 'RM ' . number_class($booking->deposit_paid) . ' Deposit paid successfully via Touch n Go eWallet. Booking confirmed!');
    }

    // Cancellation Invoice & Deposit Payout receipt logic (EO-03)
    public function processCancellation(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        // Verify authorization (only traveler or guide can cancel)
        if (Auth::id() !== $booking->traveler_id && Auth::id() !== $booking->guide_id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'cancellation_reason' => 'required|string',
        ]);

        $previousStatus = $booking->status;

        // If cancelled by traveler last minute and was confirmed, 50% deposit goes to guide
        $cancellationPayout = 0.00;
        $paymentStatus = 'refunded';

        if ($previousStatus === 'confirmed' && $booking->payment_status === 'deposit_paid') {
            $cancellationPayout = $booking->deposit_paid; // 50% deposit paid as payout compensation to guide
            $paymentStatus = 'paid_to_guide';
        }

        $booking->update([
            'status' => 'cancelled',
            'payment_status' => $paymentStatus,
            'cancellation_payout' => $cancellationPayout,
            'cancellation_reason' => $request->cancellation_reason,
        ]);

        // Release date in guide's calendar
        Calendar::where('guide_id', $booking->guide_id)
            ->where('date', $booking->tour_date)
            ->update(['status' => 'available']);

        return redirect()->back()->with('success', 'Booking cancelled successfully. Cancellation receipt generated.');
    }

    // View cancellation payout details / receipt
    public function viewReceipt($id)
    {
        $booking = Booking::with(['traveler', 'guide.guideProfile'])->findOrFail($id);
        
        if (Auth::id() !== $booking->traveler_id && Auth::id() !== $booking->guide_id) {
            abort(403);
        }

        return view('booking.receipt', compact('booking'));
    }

    // Customer Review & Rating Entry (EI-05)
    public function submitReview(Request $request, $id)
    {
        $booking = Booking::where('id', $id)->where('traveler_id', Auth::id())->firstOrFail();

        if ($booking->status !== 'completed') {
            return redirect()->back()->withErrors(['review' => 'You can only review completed tours.']);
        }

        // Check if review already exists
        $existing = Review::where('booking_id', $booking->id)->first();
        if ($existing) {
            return redirect()->back()->withErrors(['review' => 'You have already reviewed this tour booking.']);
        }

        $request->validate([
            'rating_service' => 'required|integer|min:1|max:5',
            'rating_friendliness' => 'required|integer|min:1|max:5',
            'rating_depth' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'traveler_id' => Auth::id(),
            'guide_id' => $booking->guide_id,
            'rating_service' => $request->rating_service,
            'rating_friendliness' => $request->rating_friendliness,
            'rating_depth' => $request->rating_depth,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Thank you! Your feedback has been recorded and listed on the guide profile.');
    }

    // Complete booking (Guide action)
    public function completeBooking($id)
    {
        $booking = Booking::where('id', $id)->where('guide_id', Auth::id())->firstOrFail();

        $booking->update([
            'status' => 'completed',
            'payment_status' => 'fully_paid',
        ]);

        return redirect()->back()->with('success', 'Booking marked as completed. Full payment ledger cleared.');
    }
}

// Helper function to format numbers
function number_class($num) {
    return number_format($num, 2);
}
