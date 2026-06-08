@extends('layouts.app')

@section('content')
<div class="glass-card" style="margin-bottom: 2rem;">
    <h1>Traveler Dashboard</h1>
    <p style="color: var(--text-secondary);">
        Manage your tour itineraries, settle secure upfront deposits, submit review ratings, and review cancellation payout receipts.
    </p>
</div>

<!-- Bookings Table -->
<div class="glass-card">
    <h2 style="font-size: 1.35rem; margin-bottom: 1rem;"><i class="fa-solid fa-plane-arrival"></i> Your Tour Reservations</h2>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tour Date</th>
                    <th>Tour Guide</th>
                    <th>Hours</th>
                    <th>Destination</th>
                    <th>Total Price</th>
                    <th>Deposit Status</th>
                    <th>Booking Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td><strong>{{ $booking->tour_date->format('d M Y') }}</strong></td>
                        <td>
                            {{ $booking->guide->name }}
                            @if($booking->guide->guideProfile->verified_badge)
                                <i class="fa-solid fa-circle-check" style="color: var(--accent-emerald); font-size: 0.8rem;" title="MOTAC Verified Guide"></i>
                            @endif
                        </td>
                        <td>{{ $booking->hours }} hrs</td>
                        <td>{{ $booking->destination }}</td>
                        <td>RM {{ number_format($booking->total_price, 2) }}</td>
                        <td>
                            @if($booking->payment_status === 'deposit_paid')
                                <span style="color: var(--accent-emerald); font-weight:600;"><i class="fa-solid fa-shield-check"></i> RM {{ number_format($booking->deposit_paid, 2) }} Paid</span>
                            @elseif($booking->payment_status === 'fully_paid')
                                <span style="color: var(--accent-cyan); font-weight:600;"><i class="fa-solid fa-circle-check"></i> Fully Paid</span>
                            @elseif($booking->payment_status === 'paid_to_guide')
                                <span style="color: var(--accent-rose); font-weight:600;"><i class="fa-solid fa-hand-holding-dollar"></i> Paid to Guide</span>
                            @elseif($booking->payment_status === 'refunded')
                                <span style="color: var(--text-muted); text-decoration: line-through;">Refunded</span>
                            @else
                                <span style="color: var(--accent-amber); font-weight:600;"><i class="fa-solid fa-circle-exclamation"></i> RM {{ number_format($booking->deposit_paid, 2) }} Pending</span>
                            @endif
                        </td>
                        <td>
                            @if($booking->status === 'completed')
                                <span class="badge badge-success">Completed</span>
                            @elseif($booking->status === 'confirmed')
                                <span class="badge badge-info">Confirmed</span>
                            @elseif($booking->status === 'cancelled')
                                <span class="badge badge-danger">Cancelled</span>
                            @else
                                <span class="badge badge-pending">Pending</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.4rem;">
                                @if($booking->status === 'pending' && $booking->payment_status === 'unpaid')
                                    <a href="{{ route('bookings.checkout', $booking->id) }}" class="btn-primary" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;">
                                        Pay Deposit
                                    </a>
                                @endif

                                @if($booking->status === 'confirmed')
                                    <button type="button" onclick="showCancelModal('{{ $booking->id }}')" class="btn-danger" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;">
                                        Cancel Tour
                                    </button>
                                @endif

                                @if($booking->status === 'completed' && !$booking->review)
                                    <button type="button" onclick="showReviewModal('{{ $booking->id }}')" class="btn-success" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;">
                                        Leave Review
                                    </button>
                                @endif

                                @if($booking->status === 'cancelled' && $booking->cancellation_payout > 0)
                                    <a href="{{ route('bookings.receipt', $booking->id) }}" class="btn-secondary" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;">
                                        Receipt
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--text-muted); padding: 2.5rem;">
                            No historical tour bookings registered in your traveler portal database.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Cancellation Modal (EO-03 trigger) -->
<div id="cancelModal" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center;">
    <div class="glass-card" style="max-width: 450px; width: 90%;">
        <h3>Cancel Tour Reservation</h3>
        <p style="color: var(--text-secondary); font-size:0.875rem; margin-top:0.5rem; margin-bottom: 1rem; border-left:3px solid var(--accent-rose); padding-left:0.5rem;">
            <strong>IMPORTANT:</strong> If you cancel this confirmed booking, the upfront deposit of 50% (RM {{ number_format($booking->deposit_paid ?? 0, 2) }}) will be paid to the guide as cancellation compensation.
        </p>
        <form id="cancelForm" method="POST">
            @csrf
            <div class="form-group">
                <label for="cancellation_reason" class="form-label">Reason for Cancellation</label>
                <textarea name="cancellation_reason" id="cancellation_reason" class="form-control" placeholder="Provide cancellation details..." required></textarea>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1rem;">
                <button type="button" onclick="closeCancelModal()" class="btn-secondary">Close</button>
                <button type="submit" class="btn-danger">Confirm Cancellation</button>
            </div>
        </form>
    </div>
</div>

<!-- Review Entry Modal (EI-05) -->
<div id="reviewModal" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center;">
    <div class="glass-card" style="max-width: 500px; width: 90%;">
        <h3>Submit Tour Feedback</h3>
        <p style="color: var(--text-secondary); font-size:0.875rem; margin-bottom: 1.5rem;">
            Provide multi-criteria numerical ratings to establish guide service quality signals.
        </p>
        <form id="reviewForm" method="POST">
            @csrf

            <!-- Service Quality -->
            <div class="rating-slider-container">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span class="form-label" style="margin-bottom:0;"><i class="fa-solid fa-headphones-simple"></i> Customer Service Quality</span>
                    <strong id="valService" style="color: var(--accent-cyan)">5</strong>
                </div>
                <input type="range" name="rating_service" min="1" max="5" value="5" class="form-control" style="padding:0; height:auto; cursor: pointer;" oninput="document.getElementById('valService').innerText = this.value">
                <div class="slider-labels">
                    <span>Unsatisfactory</span>
                    <span>Excellent</span>
                </div>
            </div>

            <!-- Friendliness -->
            <div class="rating-slider-container">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span class="form-label" style="margin-bottom:0;"><i class="fa-solid fa-face-smile"></i> Guide Friendliness</span>
                    <strong id="valFriendliness" style="color: var(--accent-cyan)">5</strong>
                </div>
                <input type="range" name="rating_friendliness" min="1" max="5" value="5" class="form-control" style="padding:0; height:auto; cursor: pointer;" oninput="document.getElementById('valFriendliness').innerText = this.value">
                <div class="slider-labels">
                    <span>Cold</span>
                    <span>Extremely Welcoming</span>
                </div>
            </div>

            <!-- Educational Depth -->
            <div class="rating-slider-container">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span class="form-label" style="margin-bottom:0;"><i class="fa-solid fa-graduation-cap"></i> Educational Depth & Knowledge</span>
                    <strong id="valDepth" style="color: var(--accent-cyan)">5</strong>
                </div>
                <input type="range" name="rating_depth" min="1" max="5" value="5" class="form-control" style="padding:0; height:auto; cursor: pointer;" oninput="document.getElementById('valDepth').innerText = this.value">
                <div class="slider-labels">
                    <span>Lacked Detail</span>
                    <span>Highly Informative</span>
                </div>
            </div>

            <div class="form-group" style="margin-top: 1rem;">
                <label for="comment" class="form-label">Detailed Comments</label>
                <textarea name="comment" id="comment" class="form-control" placeholder="Write feedback regarding guide friendliness, service quality, and educational depth..." required></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.5rem;">
                <button type="button" onclick="closeReviewModal()" class="btn-secondary">Close</button>
                <button type="submit" class="btn-success"><i class="fa-solid fa-paper-plane"></i> Submit Review</button>
            </div>
        </form>
    </div>
</div>

<script>
    function showCancelModal(bookingId) {
        const modal = document.getElementById('cancelModal');
        const form = document.getElementById('cancelForm');
        form.action = `/bookings/${bookingId}/cancel`;
        modal.style.display = 'flex';
    }

    function closeCancelModal() {
        document.getElementById('cancelModal').style.display = 'none';
    }

    function showReviewModal(bookingId) {
        const modal = document.getElementById('reviewModal');
        const form = document.getElementById('reviewForm');
        form.action = `/bookings/${bookingId}/review`;
        modal.style.display = 'flex';
    }

    function closeReviewModal() {
        document.getElementById('reviewModal').style.display = 'none';
    }
</script>
@endsection
