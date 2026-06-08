@extends('layouts.app')

@section('content')
<div class="grid-sidebar">
    
    <!-- Sidebar Navigation -->
    <div>
        <div class="glass-card" style="padding: 1.25rem;">
            <h3 style="font-size: 1rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 1rem; font-weight: 700;">
                Guide Control Panel
            </h3>
            <nav class="sidebar-nav">
                <a href="{{ route('guide.dashboard') }}" class="sidebar-link active">
                    <i class="fa-solid fa-chart-line"></i> Bookkeeping & Profit
                </a>
                <a href="{{ route('guide.calendar') }}" class="sidebar-link">
                    <i class="fa-solid fa-calendar-days"></i> Calendar Scheduler
                </a>
                <a href="{{ route('guide.profile.edit') }}" class="sidebar-link">
                    <i class="fa-solid fa-id-card"></i> Profile & MOTAC
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content Area -->
    <div>
        <div class="glass-card" style="margin-bottom: 2rem;">
            <h1>Bookkeeping & Net Profit Analytics</h1>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
                Real-time ledger overview tracking cumulative payouts, deductions, and finalized profit lines.
            </p>

            <!-- Stat Card Grid (EO-02) -->
            <div class="stat-grid">
                <div class="stat-card">
                    <div class="stat-label">Gross Earnings</div>
                    <div class="stat-value" style="color: var(--text-primary);">RM {{ number_format($grossEarnings, 2) }}</div>
                    <div class="stat-sub"><i class="fa-solid fa-money-bill-trend-up"></i> Total contract values</div>
                </div>

                <div class="stat-card" style="border-color: rgba(244, 63, 94, 0.2);">
                    <div class="stat-label">Platform Comm. (10%)</div>
                    <div class="stat-value" style="color: var(--accent-rose);">-RM {{ number_format($platformDeductions, 2) }}</div>
                    <div class="stat-sub down" style="color:#fda4af;"><i class="fa-solid fa-calculator"></i> System admin fee</div>
                </div>

                <div class="stat-card" style="border-color: rgba(244, 63, 94, 0.2);">
                    <div class="stat-label">Traveler/Agent Splits</div>
                    <div class="stat-value" style="color: var(--accent-rose);">-RM {{ number_format($agentCommissionsPaid, 2) }}</div>
                    <div class="stat-sub down" style="color:#fda4af;"><i class="fa-solid fa-handshake"></i> Locked agent commissions</div>
                </div>

                <div class="stat-card" style="border-color: rgba(245, 158, 11, 0.2);">
                    <div class="stat-label">Est. Operational Costs</div>
                    <div class="stat-value" style="color: var(--accent-amber);">-RM {{ number_format($travelCosts, 2) }}</div>
                    <div class="stat-sub" style="color:#fde047;"><i class="fa-solid fa-car"></i> Fuel, tolls, permits</div>
                </div>
            </div>

            <!-- Net Profit Visualizer Card -->
            <div style="background: linear-gradient(135deg, var(--bg-card) 0%, rgba(16, 185, 129, 0.08) 100%); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 12px; padding: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h3 style="color: var(--accent-emerald); font-size: 1.1rem; margin-bottom: 0.25rem;"><i class="fa-solid fa-wallet"></i> Take-Home Net Profit</h3>
                    <p style="color: var(--text-secondary); font-size: 0.85rem;">Calculated ledger surplus cleared and ready for electronic bank withdrawal transfer.</p>
                </div>
                <div style="font-size: 2.25rem; font-weight: 800; color: var(--accent-emerald);">
                    RM {{ number_format($netProfit, 2) }}
                </div>
            </div>
        </div>

        <!-- Bookings Management Ledger (ILF-02 / ILF-03) -->
        <div class="glass-card">
            <h2 style="font-size: 1.35rem; margin-bottom: 1rem;"><i class="fa-solid fa-list-check"></i> Tour Booking & Scheduling Ledger</h2>
            
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tour Date</th>
                            <th>Traveler</th>
                            <th>Hours</th>
                            <th>Destination</th>
                            <th>Invoice Total</th>
                            <th>Payout Details</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td><strong>{{ $booking->tour_date->format('d M Y') }}</strong></td>
                                <td>{{ $booking->traveler->name }}</td>
                                <td>{{ $booking->hours }} hrs</td>
                                <td>
                                    @if($booking->destination !== 'Local')
                                        <span class="badge badge-info" style="font-size: 0.65rem;">{{ $booking->destination }}</span>
                                    @else
                                        Local
                                    @endif
                                </td>
                                <td>RM {{ number_format($booking->total_price, 2) }}</td>
                                <td>
                                    @if($booking->status === 'cancelled')
                                        <span style="color: var(--accent-rose); font-size: 0.85rem;">
                                            Comp: <strong>RM {{ number_format($booking->cancellation_payout, 2) }}</strong>
                                        </span>
                                    @else
                                        <span style="color: var(--text-secondary); font-size: 0.85rem;">
                                            Dep: RM {{ number_format($booking->deposit_paid, 2) }}
                                        </span>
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
                                        @if($booking->status === 'confirmed')
                                            <form action="{{ route('bookings.complete', $booking->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn-success" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;" title="Mark tour as completed and clear payments">
                                                    Complete
                                                </button>
                                            </form>
                                        @endif

                                        @if($booking->status === 'cancelled' && $booking->cancellation_payout > 0)
                                            <a href="{{ route('bookings.receipt', $booking->id) }}" class="btn-secondary" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;" title="View Cancellation Payout Receipt">
                                                Receipt
                                            </a>
                                        @endif
                                        
                                        @if($booking->status === 'confirmed')
                                            <!-- Cancellation trigger by guide -->
                                            <button type="button" onclick="showCancelModal('{{ $booking->id }}')" class="btn-danger" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;">
                                                Cancel
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                                    No booking transactions logged in your database ledger yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Simple Cancel Modal -->
<div id="cancelModal" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center;">
    <div class="glass-card" style="max-width: 450px; width: 90%;">
        <h3>Cancel Booking Assignment</h3>
        <p style="color: var(--text-secondary); font-size:0.875rem; margin-bottom: 1rem;">
            Are you sure you want to cancel this booking? This will clear the schedule. 
        </p>
        <form id="cancelForm" method="POST">
            @csrf
            <div class="form-group">
                <label for="cancellation_reason" class="form-label">Reason for Cancellation</label>
                <textarea name="cancellation_reason" id="cancellation_reason" class="form-control" placeholder="Provide reason..." required></textarea>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1rem;">
                <button type="button" onclick="closeCancelModal()" class="btn-secondary">Close</button>
                <button type="submit" class="btn-danger">Confirm Cancel</button>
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
</script>
@endsection
