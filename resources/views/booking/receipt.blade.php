@extends('layouts.app')

@section('content')
<div style="max-width: 700px; margin: 3rem auto;">
    
    <div style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
        <button onclick="window.print()" class="btn-secondary" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
            <i class="fa-solid fa-print"></i> Print Document
        </button>
        <a href="{{ Auth::user()->isGuide() ? route('guide.dashboard') : route('traveler.dashboard') }}" class="btn-primary" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
            Return to Dashboard
        </a>
    </div>

    <!-- Receipt Card (EO-03) -->
    <div class="glass-card" style="border-color: rgba(244, 63, 94, 0.4); padding: 2.5rem; position: relative;">
        <!-- Watermark / Status Stamp -->
        <div style="position: absolute; top: 2rem; right: 2rem; border: 3px solid rgba(244, 63, 94, 0.3); color: rgba(244, 63, 94, 0.4); font-size: 1.25rem; font-weight: 800; padding: 0.4rem 1rem; border-radius: 6px; text-transform: uppercase; transform: rotate(10deg); user-select: none;">
            DEP Payout Cleared
        </div>

        <!-- Header -->
        <div style="border-bottom: 1px solid var(--border-glass); padding-bottom: 1.5rem; margin-bottom: 1.5rem;">
            <h1 style="font-size: 1.75rem; margin-bottom: 0.25rem; background: linear-gradient(135deg, #fda4af 0%, #f43f5e 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                Cancellation Invoice & Deposit Payout Receipt
            </h1>
            <p style="color: var(--text-muted); font-size: 0.85rem;">
                Issued under Platform Rule 4.2 (Upfront Deposit Guarantees) | Tx Ref: TGMS-CNL-{{ $booking->id }}
            </p>
        </div>

        <!-- Details Grid -->
        <div class="grid-2" style="grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem; font-size: 0.9rem;">
            <div>
                <strong style="color: var(--text-muted); display: block; margin-bottom: 0.25rem; text-transform: uppercase; font-size: 0.75rem;">Tour Details:</strong>
                <span style="color: var(--text-primary); font-size:1.05rem; font-weight:700;">{{ $booking->tour_date->format('l, d M Y') }}</span>
                <span style="display: block; color: var(--text-secondary); margin-top: 0.25rem;">Hub: {{ $booking->destination }}</span>
                <span style="display: block; color: var(--text-secondary);">Duration: {{ $booking->hours }} Hours</span>
            </div>
            
            <div style="text-align: right;">
                <strong style="color: var(--text-muted); display: block; margin-bottom: 0.25rem; text-transform: uppercase; font-size: 0.75rem;">Parties Involved:</strong>
                <span style="color: var(--text-primary); display:block;"><strong>Guide:</strong> {{ $booking->guide->name }}</span>
                <span style="color: var(--text-primary); display:block;"><strong>Traveler:</strong> {{ $booking->traveler->name }}</span>
                @if($booking->agreement)
                    <span style="color: var(--accent-cyan); display:block; font-size: 0.8rem;">Agent: {{ $booking->agreement->agent->name }} Split</span>
                @endif
            </div>
        </div>

        <!-- Financial Breakdown Table -->
        <div style="background: rgba(0, 0, 0, 0.2); border: 1px solid var(--border-glass); border-radius: 8px; padding: 1.25rem; margin-bottom: 2rem;">
            <h3 style="font-size: 1rem; margin-bottom: 0.75rem; color:#a5b4fc;"><i class="fa-solid fa-file-invoice-dollar"></i> Adjustments & Payout Ledger</h3>
            
            <div class="pricing-line">
                <span>Original Tour Total Cost:</span>
                <strong>RM {{ number_format($booking->total_price, 2) }}</strong>
            </div>
            <div class="pricing-line">
                <span>Upfront Deposit Paid (50%):</span>
                <strong>RM {{ number_format($booking->deposit_paid, 2) }}</strong>
            </div>
            <div class="pricing-line" style="border-top:1px dashed var(--border-glass); padding-top:0.5rem; margin-top:0.5rem;">
                <span>Traveler Refund Issued:</span>
                <strong style="color: var(--text-muted);">RM 0.00</strong>
            </div>
            <div class="pricing-line-deposit" style="margin-top: 0.25rem; font-size:1.1rem; color: var(--accent-emerald);">
                <span>Automated Payout to Guide (50% Rule):</span>
                <strong>RM {{ number_format($booking->cancellation_payout, 2) }}</strong>
            </div>
        </div>

        <!-- Reason and Policy compliance details -->
        <div class="glass-card" style="padding: 1.25rem; background: rgba(244, 63, 94, 0.03); border-color: rgba(244, 63, 94, 0.15); margin-bottom: 1.5rem;">
            <strong style="color:#fca5a5; display:block; font-size:0.9rem; margin-bottom:0.4rem;">Cancellation Reason Details:</strong>
            <p style="color: var(--text-secondary); font-style:italic; font-size:0.9rem;">
                "{{ $booking->cancellation_reason }}"
            </p>
        </div>

        <div style="font-size: 0.8rem; color: var(--text-muted); line-height: 1.5; border-top: 1px solid var(--border-glass); padding-top: 1rem; text-align: center;">
            <i class="fa-solid fa-circle-info"></i> <strong>Platform Policy:</strong> Freelance guides dedicate specific shift windows. Last-minute cancellations result in deposit payout releases to guide to offset scheduling risks, in compliance with standard MOTAC tourism industry guidelines.
        </div>
    </div>
</div>
@endsection
