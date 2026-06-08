@extends('layouts.app')

@section('content')
<div style="max-width: 650px; margin: 3rem auto;">
    <div class="glass-card" style="border-color: rgba(6, 182, 212, 0.4);">
        <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fa-solid fa-credit-card" style="color: var(--accent-cyan);"></i> Simulated E-Wallet Checkout Gateway
        </h2>
        <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-glass); padding-bottom: 0.75rem;">
            Secure Electronic Payment Interface - Malaysia Online E-Banking Server Integration.
        </p>

        <!-- Booking Invoice Details (EO-01) -->
        <div style="background: rgba(0,0,0,0.2); border: 1px solid var(--border-glass); border-radius: 8px; padding: 1.25rem; margin-bottom: 2rem;">
            <h3 style="font-size: 1rem; margin-bottom: 0.75rem; color:#a5b4fc;"><i class="fa-solid fa-receipt"></i> Transaction Summary</h3>
            <div class="pricing-line">
                <span>Tour Assignment Date:</span>
                <strong>{{ $booking->tour_date->format('l, d M Y') }}</strong>
            </div>
            <div class="pricing-line">
                <span>Assigned Licensed Guide:</span>
                <strong>{{ $booking->guide->name }}</strong>
            </div>
            <div class="pricing-line">
                <span>Total Cumulative Hours:</span>
                <strong>{{ $booking->hours }} hours</strong>
            </div>
            <div class="pricing-line">
                <span>Travel Destination Hub:</span>
                <strong>{{ $booking->destination }}</strong>
            </div>
            <div class="pricing-line" style="border-top:1px dashed var(--border-glass); padding-top:0.5rem; margin-top:0.5rem;">
                <span>Full Tour Price Invoice:</span>
                <strong>RM {{ number_format($booking->total_price, 2) }}</strong>
            </div>
            <div class="pricing-line-deposit" style="margin-top: 0.25rem; font-size:1.05rem;">
                <span>Required Upfront Deposit (50%):</span>
                <strong>RM {{ number_format($booking->deposit_paid, 2) }}</strong>
            </div>
        </div>

        <!-- Checkout Form (EIF-02) -->
        <form action="{{ route('bookings.pay', $booking->id) }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Select Payment Channel</label>
                <div class="grid-2" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 0;">
                    <label style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-glass); border-radius: 8px; padding: 1rem; display: flex; align-items: center; gap: 0.75rem; cursor: pointer; transition: var(--transition);">
                        <input type="radio" name="payment_method" value="tng" checked style="accent-color: var(--primary); width:18px; height:18px;">
                        <div>
                            <strong style="display:block; font-size:0.9rem; color:var(--text-primary);">Touch 'n Go eWallet</strong>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">Instant e-wallet transfer</span>
                        </div>
                    </label>

                    <label style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-glass); border-radius: 8px; padding: 1rem; display: flex; align-items: center; gap: 0.75rem; cursor: pointer; transition: var(--transition);">
                        <input type="radio" name="payment_method" value="bank_transfer" style="accent-color: var(--primary); width:18px; height:18px;">
                        <div>
                            <strong style="display:block; font-size:0.9rem; color:var(--text-primary);">FPX E-Banking</strong>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">Secure bank debit transfer</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="form-group" id="tngInput">
                <label for="account_number" class="form-label" id="lblAccount">Registered Mobile Number (TNG)</label>
                <input type="text" name="account_number" id="account_number" class="form-control" placeholder="e.g. +60123456789" required value="+6012-345 6789">
            </div>

            <div style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: 8px; padding: 1rem; font-size: 0.85rem; color: var(--accent-emerald); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <i class="fa-solid fa-lock" style="font-size: 1.25rem;"></i>
                <p>This is a secure gateway connection. Your transaction details are encrypted under PDPA 2010 regulations.</p>
            </div>

            <div style="display:flex; justify-content:space-between; gap:1rem;">
                <a href="{{ route('traveler.dashboard') }}" class="btn-secondary" style="flex:1;">Cancel Transaction</a>
                <button type="submit" class="btn-primary" style="flex:1.5;">Authorize RM {{ number_format($booking->deposit_paid, 2) }} Payout</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const radios = document.querySelectorAll('input[name="payment_method"]');
        const lblAccount = document.getElementById('lblAccount');
        const accountInput = document.getElementById('account_number');

        radios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'tng') {
                    lblAccount.innerText = "Registered Mobile Number (TNG)";
                    accountInput.placeholder = "e.g. +60123456789";
                    accountInput.value = "+6012-345 6789";
                } else {
                    lblAccount.innerText = "Malaysian Bank Choice & Account Number";
                    accountInput.placeholder = "e.g. Maybank2U / CIMB Clicks - 1628394982";
                    accountInput.value = "Maybank2u - 162489592231";
                }
            });
        });
    });
</script>
@endsection
