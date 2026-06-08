@extends('layouts.app')

@section('content')
<div style="margin-bottom: 1.5rem;">
    <a href="{{ route('directory') }}" class="btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">
        <i class="fa-solid fa-arrow-left"></i> Back to Directory
    </a>
</div>

<div class="grid-sidebar" style="grid-template-columns: 1fr 420px; gap: 2rem;">
    
    <!-- Left Column: Guide Information & Reviews -->
    <div>
        <div class="glass-card" style="margin-bottom: 2rem;">
            <!-- Header section -->
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem; border-bottom: 1px solid var(--border-glass); padding-bottom: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <h1 style="font-size: 2.5rem; margin-bottom: 0.25rem; display: flex; align-items: center; gap: 0.5rem; color: var(--text-primary);">
                        {{ $guide->name }}
                        @if($guide->guideProfile->verified_badge)
                            <span class="badge badge-success" style="font-size: 0.8rem; vertical-align: middle;">
                                <i class="fa-solid fa-circle-check"></i> MOTAC Verified
                            </span>
                        @endif
                    </h1>
                    <div style="color: var(--text-secondary); font-size: 1.05rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fa-solid fa-map-marker-alt" style="color: var(--primary);"></i> Hub Location: <strong>{{ $guide->guideProfile->location }}</strong>
                    </div>
                </div>
                
                <div style="text-align: right;">
                    <div style="font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; font-weight:600;">Standard Shift Rate</div>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--accent-cyan);">RM {{ number_format($guide->guideProfile->base_daily_rate, 2) }}</div>
                    <div style="font-size: 0.8rem; color: var(--text-secondary);">Covers up to 8 hours</div>
                </div>
            </div>

            <!-- Bio -->
            <div style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.25rem; margin-bottom: 0.75rem;"><i class="fa-solid fa-address-card" style="color: var(--primary);"></i> Biography</h2>
                <p style="color: var(--text-secondary); line-height: 1.7; font-size: 1.05rem; white-space: pre-line;">
                    {{ $guide->guideProfile->bio }}
                </p>
            </div>

            <!-- Languages & Niches details -->
            <div class="grid-2" style="grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div style="background: rgba(255, 255, 255, 0.02); padding: 1.25rem; border-radius: 12px; border: 1px solid var(--border-glass);">
                    <h3 style="font-size: 1rem; margin-bottom: 0.75rem; color: #a5b4fc;"><i class="fa-solid fa-language"></i> Language Proficiencies</h3>
                    <ul style="list-style-type: none; padding-left: 0; display: flex; flex-direction: column; gap: 0.4rem;">
                        @foreach($guide->guideProfile->languages as $lang)
                            <li style="color: var(--text-secondary);"><i class="fa-solid fa-check" style="color: var(--accent-emerald); font-size:0.85rem; margin-right:0.5rem;"></i> {{ $lang }}</li>
                        @endforeach
                    </ul>
                </div>

                <div style="background: rgba(255, 255, 255, 0.02); padding: 1.25rem; border-radius: 12px; border: 1px solid var(--border-glass);">
                    <h3 style="font-size: 1rem; margin-bottom: 0.75rem; color: #a5b4fc;"><i class="fa-solid fa-circle-nodes"></i> Core Tour Niches</h3>
                    <div style="display: flex; gap: 0.4rem; flex-wrap: wrap;">
                        @foreach($guide->guideProfile->niches as $niche)
                            <span class="badge badge-info" style="font-size: 0.75rem; background: rgba(6, 182, 212, 0.15); padding: 0.35rem 0.75rem;">
                                {{ $niche }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- MOTAC badge details -->
            <div style="background: rgba(16, 185, 129, 0.04); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: 12px; padding: 1.25rem; display: flex; gap: 1rem; align-items: center;">
                <i class="fa-solid fa-award" style="font-size: 2.25rem; color: var(--accent-emerald);"></i>
                <div>
                    <strong style="color: var(--text-primary); font-size: 0.95rem;">MOTAC Certified Compliance Status</strong>
                    <p style="color: var(--text-secondary); font-size: 0.85rem; margin-top: 0.15rem;">
                        License ID: <code style="color: var(--accent-cyan);">{{ $guide->guideProfile->license_number ?: 'Not Set' }}</code>. Verified in reference database index registry of Ministry of Tourism, Arts and Culture Malaysia.
                    </p>
                </div>
            </div>

        </div>

        <!-- Traveler Reviews Grid (EQ-02 / ILF-04) -->
        <div class="glass-card">
            <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fa-solid fa-star" style="color: var(--accent-amber);"></i> Community Ratings & Reviews
            </h2>

            @if($ratings['count'] > 0)
                <!-- Multi-criteria numerical rating statistics breakdown -->
                <div style="display: grid; grid-template-columns: 180px 1fr; gap: 2rem; margin-bottom: 2.5rem; border-bottom: 1px solid var(--border-glass); padding-bottom: 2rem;">
                    <!-- Big Total Average -->
                    <div style="text-align: center; background: rgba(255,255,255,0.02); border: 1px solid var(--border-glass); border-radius: 12px; padding: 1.5rem; display:flex; flex-direction:column; justify-content:center;">
                        <div style="font-size: 3rem; font-weight: 800; color: var(--text-primary);">{{ $ratings['total'] }}</div>
                        <div style="display:flex; justify-content:center; gap:0.25rem; color: var(--accent-amber); margin-bottom:0.5rem;">
                            @for($i=1; $i<=5; $i++)
                                <i class="fa-solid fa-star{{ $i <= round($ratings['total']) ? '' : '-half-stroke' }}"></i>
                            @endfor
                        </div>
                        <div style="font-size: 0.85rem; color: var(--text-secondary);">Based on {{ $ratings['count'] }} tours</div>
                    </div>
                    <!-- Criteria Bars -->
                    <div style="display: flex; flex-direction: column; justify-content: center; gap: 1rem;">
                        <!-- Service Depth -->
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.25rem;">
                                <span><i class="fa-solid fa-headphones-simple"></i> Customer Service Quality</span>
                                <strong>{{ $ratings['service'] }} / 5</strong>
                            </div>
                            <div style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 3px; overflow: hidden;">
                                <div style="height: 100%; width: {{ ($ratings['service']/5)*100 }}%; background: var(--primary); border-radius: 3px;"></div>
                            </div>
                        </div>
                        <!-- Friendliness -->
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.25rem;">
                                <span><i class="fa-solid fa-face-smile"></i> Guide Friendliness & Demeanor</span>
                                <strong>{{ $ratings['friendliness'] }} / 5</strong>
                            </div>
                            <div style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 3px; overflow: hidden;">
                                <div style="height: 100%; width: {{ ($ratings['friendliness']/5)*100 }}%; background: var(--accent-cyan); border-radius: 3px;"></div>
                            </div>
                        </div>
                        <!-- Educational depth -->
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.25rem;">
                                <span><i class="fa-solid fa-graduation-cap"></i> Educational Depth & Lore Expertise</span>
                                <strong>{{ $ratings['depth'] }} / 5</strong>
                            </div>
                            <div style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 3px; overflow: hidden;">
                                <div style="height: 100%; width: {{ ($ratings['depth']/5)*100 }}%; background: var(--accent-emerald); border-radius: 3px;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Feedbacks List -->
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    @foreach($guide->reviews as $rev)
                        <div style="border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 1.5rem;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <div>
                                    <strong style="color: var(--text-primary);">{{ $rev->traveler->name }}</strong>
                                    <span style="font-size: 0.8rem; color: var(--text-muted); margin-left: 0.5rem;">
                                        {{ $rev->created_at->format('M Y') }}
                                    </span>
                                </div>
                                <div style="display: flex; gap: 0.15rem; color: var(--accent-amber); font-size: 0.8rem;">
                                    @php
                                        $score = round(($rev->rating_service + $rev->rating_friendliness + $rev->rating_depth) / 3);
                                    @endphp
                                    @for($i=1; $i<=5; $i++)
                                        <i class="fa-solid fa-star{{ $i <= $score ? '' : '-half-stroke' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <p style="color: var(--text-secondary); font-size: 0.95rem; font-style: italic; line-height: 1.6;">
                                "{{ $rev->comment }}"
                            </p>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                    <i class="fa-solid fa-comments-question" style="font-size: 2.5rem; margin-bottom: 0.75rem;"></i>
                    <p>No historical reviews logged for this guide yet. Be the first to book and leave feedback!</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Right Column: Interactive Booking Widget -->
    <div>
        <div class="glass-card" style="position: sticky; top: 6rem; border-color: rgba(99, 102, 241, 0.3);">
            <h2 style="font-size: 1.35rem; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-glass); padding-bottom: 0.75rem; color: var(--text-primary);">
                <i class="fa-solid fa-calendar-days" style="color: var(--primary);"></i> Secure Booking Portal
            </h2>

            @auth
                @if(Auth::user()->isTraveler())
                    <form action="{{ route('bookings.create') }}" method="POST" id="bookingForm">
                        @csrf
                        <input type="hidden" name="guide_id" value="{{ $guide->id }}">

                        <div class="form-group">
                            <label for="tour_date" class="form-label">Select Operational Date</label>
                            <select name="tour_date" id="tour_date" class="form-control" required style="cursor: pointer;">
                                <option value="">Select available date...</option>
                                @foreach($availableDates as $date)
                                    <option value="{{ $date }}">{{ \Carbon\Carbon::parse($date)->format('D, d M Y') }}</option>
                                @endforeach
                            </select>
                            @if($availableDates->isEmpty())
                                <span style="font-size: 0.75rem; color: var(--accent-rose);">No dates marked as available.</span>
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="hours" class="form-label">Cumulative Hours</label>
                            <input type="number" name="hours" id="hours" class="form-control" min="1" max="24" value="8" required>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">Standard shift is 8 hrs. Overtime applies after.</span>
                        </div>

                        <div class="form-group">
                            <label for="party_size" class="form-label">Party Size Limits</label>
                            <input type="number" name="party_size" id="party_size" class="form-control" min="1" max="50" value="1" required>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">Base covers up to 4 travelers. RM25/tourist extra surcharge.</span>
                        </div>

                        <div class="form-group">
                            <label for="destination" class="form-label">Destination Zone</label>
                            <select name="destination" id="destination" class="form-control" style="cursor: pointer;">
                                <option value="Local">Local (Kuala Lumpur & Hub)</option>
                                <option value="Singapore">Singapore (Cross-Border Surcharge)</option>
                                <option value="Thailand">Thailand (Cross-Border Surcharge)</option>
                            </select>
                        </div>

                        <!-- Commission Agreement lookup dropdown -->
                        @if(!$agreements->isEmpty())
                            <div class="form-group" style="background: rgba(99, 102, 241, 0.05); border: 1px dashed rgba(99, 102, 241, 0.3); padding: 0.75rem; border-radius: 8px;">
                                <label for="agreement_id" class="form-label" style="color:#a5b4fc; font-size: 0.8rem;"><i class="fa-solid fa-handshake"></i> Agent Booking Commission Agreement</label>
                                <select name="agreement_id" id="agreement_id" class="form-control" style="font-size:0.8rem; height:36px; padding:0.25rem 0.5rem; cursor: pointer;">
                                    <option value="">Book as direct traveler (No agent cut)</option>
                                    @foreach($agreements as $ag)
                                        <option value="{{ $ag->id }}">
                                            {{ $ag->agent->name }} split ({{ round($ag->package_split_percentage) }}% agent / {{ 100 - round($ag->package_split_percentage) }}% guide)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <!-- Real-time Dynamic Tour Cost Calculator (EO-01 / EO-03) -->
                        <div class="pricing-breakdown-panel">
                            <h3 style="font-size: 0.9rem; margin-bottom: 0.75rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 0.5rem; color: var(--text-primary);">
                                <i class="fa-solid fa-file-invoice-dollar"></i> Estimated Cost Breakdown
                            </h3>
                            <div class="pricing-line">
                                <span>Base Daily Rate (8h)</span>
                                <strong>RM <span id="lblBaseRate">0.00</span></strong>
                            </div>
                            <div class="pricing-line" id="overtimeRow">
                                <span>Overtime Surcharge (<span id="lblOvertimeHrs">0</span> hrs)</span>
                                <strong>RM <span id="lblOvertimePrice">0.00</span></strong>
                            </div>
                            <div class="pricing-line" id="partyRow">
                                <span>Extra Party Surcharge (<span id="lblExtraParty">0</span> pax)</span>
                                <strong>RM <span id="lblPartyPrice">0.00</span></strong>
                            </div>
                            <div class="pricing-line" id="crossBorderRow">
                                <span>Cross-Border Surcharge</span>
                                <strong>RM <span id="lblCrossBorder">0.00</span></strong>
                            </div>
                            <div class="pricing-line-total">
                                <span>Estimated Invoice Total</span>
                                <strong>RM <span id="lblTotal">0.00</span></strong>
                            </div>
                            <div class="pricing-line-deposit" style="margin-top: 0.5rem; font-size:0.85rem;">
                                <span>Upfront 50% Deposit Due</span>
                                <strong>RM <span id="lblDeposit">0.00</span></strong>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary" style="width: 100%; padding: 0.8rem; margin-top: 1.5rem;" {{ $availableDates->isEmpty() ? 'disabled' : '' }}>
                            <i class="fa-solid fa-circle-check"></i> Submit Booking Request
                        </button>
                    </form>
                @else
                    <div style="background: rgba(245, 158, 11, 0.05); border: 1px solid rgba(245, 158, 11, 0.2); border-radius: 8px; padding: 1rem; font-size: 0.9rem; color: var(--accent-amber); text-align: center;">
                        <i class="fa-solid fa-triangle-exclamation" style="font-size: 1.5rem; margin-bottom: 0.5rem;"></i>
                        <p>Dashboard actions restricted. Bookings can only be created by logged-in Travelers.</p>
                    </div>
                @endif
            @else
                <div style="text-align: center; padding: 1.5rem 0;">
                    <p style="color: var(--text-secondary); font-size:0.95rem; margin-bottom: 1.5rem;">Please register or login to reserve this guide's shift availability.</p>
                    <a href="{{ route('login') }}" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-right-to-bracket"></i> Login to Book</a>
                </div>
            @endauth

        </div>
    </div>

</div>

<!-- Real-time Cost Calculator JS -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const baseDailyRate = parseFloat("{{ $guide->guideProfile->base_daily_rate }}");
        const hourlyOvertimeRate = parseFloat("{{ $guide->guideProfile->hourly_overtime_rate }}");

        const hoursInput = document.getElementById('hours');
        const partySizeInput = document.getElementById('party_size');
        const destinationSelect = document.getElementById('destination');

        const lblBaseRate = document.getElementById('lblBaseRate');
        const lblOvertimeHrs = document.getElementById('lblOvertimeHrs');
        const lblOvertimePrice = document.getElementById('lblOvertimePrice');
        const lblExtraParty = document.getElementById('lblExtraParty');
        const lblPartyPrice = document.getElementById('lblPartyPrice');
        const lblCrossBorder = document.getElementById('lblCrossBorder');
        const lblTotal = document.getElementById('lblTotal');
        const lblDeposit = document.getElementById('lblDeposit');

        const overtimeRow = document.getElementById('overtimeRow');
        const partyRow = document.getElementById('partyRow');
        const crossBorderRow = document.getElementById('crossBorderRow');

        function calculateInvoice() {
            if (!hoursInput) return; // Not a traveler

            const hours = parseInt(hoursInput.value) || 0;
            const partySize = parseInt(partySizeInput.value) || 0;
            const destination = destinationSelect.value;

            // 1. Base rate display
            lblBaseRate.innerText = baseDailyRate.toFixed(2);

            // 2. Overtime: hours > 8
            const overtimeHrs = Math.max(0, hours - 8);
            const overtimePrice = overtimeHrs * hourlyOvertimeRate;
            lblOvertimeHrs.innerText = overtimeHrs;
            lblOvertimePrice.innerText = overtimePrice.toFixed(2);
            
            if (overtimeHrs > 0) {
                overtimeRow.style.display = 'flex';
            } else {
                overtimeRow.style.display = 'none';
            }

            // 3. Extra party: standard covers up to 4, then RM25/extra person
            const extraParty = Math.max(0, partySize - 4);
            const partyPrice = extraParty * 25.00;
            lblExtraParty.innerText = extraParty;
            lblPartyPrice.innerText = partyPrice.toFixed(2);

            if (extraParty > 0) {
                partyRow.style.display = 'flex';
            } else {
                partyRow.style.display = 'none';
            }

            // 4. Cross-Border
            let borderSurcharge = 0.00;
            if (destination === 'Singapore' || destination === 'Thailand') {
                borderSurcharge = 150.00;
            }
            lblCrossBorder.innerText = borderSurcharge.toFixed(2);

            if (borderSurcharge > 0) {
                crossBorderRow.style.display = 'flex';
            } else {
                crossBorderRow.style.display = 'none';
            }

            // 5. Total
            const total = baseDailyRate + overtimePrice + partyPrice + borderSurcharge;
            lblTotal.innerText = total.toFixed(2);

            // 6. Deposit (50%)
            const deposit = total * 0.50;
            lblDeposit.innerText = deposit.toFixed(2);
        }

        // Add listeners
        if (hoursInput) {
            hoursInput.addEventListener('input', calculateInvoice);
            partySizeInput.addEventListener('input', calculateInvoice);
            destinationSelect.addEventListener('change', calculateInvoice);

            // Run initial calculation
            calculateInvoice();
        }
    });
</script>
@endsection
