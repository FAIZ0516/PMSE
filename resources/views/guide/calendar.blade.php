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
                <a href="{{ route('guide.dashboard') }}" class="sidebar-link">
                    <i class="fa-solid fa-chart-line"></i> Bookkeeping & Profit
                </a>
                <a href="{{ route('guide.calendar') }}" class="sidebar-link active">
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
            <h1>Calendar Scheduling & Shifts Configuration</h1>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
                Block personal shift windows, open availability dates, and manage operational windows to prevent system assignment overlaps.
            </p>

            <form action="{{ route('guide.calendar.toggle') }}" method="POST" class="grid-3" style="grid-template-columns: 1fr 1fr auto; align-items: flex-end; gap: 1rem;">
                @csrf
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="date" class="form-label">Operational Date</label>
                    <input type="date" name="date" id="date" class="form-control" required min="{{ now()->toDateString() }}">
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="status" class="form-label">Availability Status</label>
                    <select name="status" id="status" class="form-control" required style="cursor: pointer;">
                        <option value="available">Open / Available for Booking</option>
                        <option value="blocked">Blocked / Unavailable for Shift</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary" style="height: 42px;">
                    <i class="fa-solid fa-calendar-plus"></i> Lock Date Status
                </button>
            </form>
        </div>

        <!-- Calendar Schedule List -->
        <div class="glass-card">
            <h2 style="font-size: 1.25rem; margin-bottom: 1rem;"><i class="fa-solid fa-calendar-check"></i> Active Shift Dates Log</h2>
            
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Shift Date</th>
                            <th>Status Flag</th>
                            <th>Details</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($calendarDates as $item)
                            <tr>
                                <td>
                                    <strong>{{ \Carbon\Carbon::parse($item->date)->format('D, d M Y') }}</strong>
                                </td>
                                <td>
                                    @if($item->status === 'available')
                                        <span class="badge badge-success">Available</span>
                                    @elseif($item->status === 'booked')
                                        <span class="badge badge-info">Booked (Locked)</span>
                                    @else
                                        <span class="badge badge-danger">Blocked / Out of Office</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->status === 'booked')
                                        <span style="font-size: 0.85rem; color: var(--text-secondary);">
                                            Locked due to confirmed tour booking assignment.
                                        </span>
                                    @else
                                        <span style="font-size: 0.85rem; color: var(--text-muted);">
                                            Manual shift status setting.
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->status !== 'booked')
                                        <form action="{{ route('guide.calendar.toggle') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="date" value="{{ $item->date }}">
                                            <input type="hidden" name="status" value="{{ $item->status === 'available' ? 'blocked' : 'available' }}">
                                            <button type="submit" class="btn-secondary" style="padding: 0.35rem 0.6rem; font-size: 0.75rem;">
                                                Toggle Status
                                            </button>
                                        </form>
                                    @else
                                        <span style="font-size: 0.75rem; color: var(--text-muted); font-style:italic;">No Actions</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                                    No shift configurations logged in database. Select dates in the form above to open booking windows.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
