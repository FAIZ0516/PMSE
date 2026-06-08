@extends('layouts.app')

@section('content')
<div style="max-width: 550px; margin: 3rem auto;">
    <div class="glass-card">
        <h2 style="text-align: center; font-weight: 800; margin-bottom: 0.5rem;">Create Account</h2>
        <p style="text-align: center; color: var(--text-secondary); margin-bottom: 2rem; font-size: 0.95rem;">
            Join the centralized Tour Guide Management System.
        </p>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Full Name / Agency Name</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Ahmad Zaki / Borneo Tours" required value="{{ old('name') }}">
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="e.g. contact@domain.com" required value="{{ old('email') }}">
            </div>

            <div class="grid-2" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 0;">
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Min 6 characters" required>
                </div>
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Re-type password" required>
                </div>
            </div>

            <div class="form-group">
                <label for="role" class="form-label">Identify As</label>
                <select name="role" id="role" class="form-control" required style="cursor: pointer;">
                    <option value="traveler" {{ old('role') === 'traveler' ? 'selected' : '' }}>Tourist / Traveler</option>
                    <option value="guide" {{ old('role') === 'guide' ? 'selected' : '' }}>Licensed Tour Guide</option>
                    <option value="agent" {{ old('role') === 'agent' ? 'selected' : '' }}>Travel Agent Partner</option>
                </select>
            </div>

            <!-- Guide-Specific Fields (EI-01 / EIF-01 validation input) -->
            <div id="guideFields" style="display: none; background: rgba(255, 255, 255, 0.02); padding: 1.25rem; border-radius: 8px; border: 1px dashed var(--border-glass); margin-bottom: 1.5rem; transition: var(--transition);">
                <h3 style="font-size: 1rem; margin-bottom: 1rem; color: #a5b4fc;"><i class="fa-solid fa-id-card"></i> Professional Licensing Details</h3>
                
                <div class="form-group">
                    <label for="license_number" class="form-label">MOTAC License Number</label>
                    <input type="text" name="license_number" id="license_number" class="form-control" placeholder="e.g. MOTAC-TG-2026-XXXX" value="{{ old('license_number') }}">
                    <span style="font-size: 0.75rem; color: var(--text-muted);">Enter 'MOTAC' in license code to auto-verify after registration.</span>
                </div>

                <div class="grid-2" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 0;">
                    <div class="form-group">
                        <label for="base_daily_rate" class="form-label">Base Daily Rate (RM / 8 hrs)</label>
                        <input type="number" step="0.01" name="base_daily_rate" id="base_daily_rate" class="form-control" placeholder="250.00" value="{{ old('base_daily_rate', 250.00) }}">
                    </div>
                    <div class="form-group">
                        <label for="location" class="form-label">Operational Hub Location</label>
                        <input type="text" name="location" id="location" class="form-control" placeholder="e.g. Kuala Lumpur, Penang" value="{{ old('location', 'Kuala Lumpur') }}">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; padding: 0.8rem; margin-top: 1rem;">
                <i class="fa-solid fa-user-plus"></i> Initialize Account
            </button>
        </form>

        <div style="margin-top: 2rem; text-align: center; font-size: 0.9rem; color: var(--text-secondary);">
            Already have an account? 
            <a href="{{ route('login') }}" style="color: var(--primary); text-decoration: none; font-weight: 600;">Sign in here</a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleSelect = document.getElementById('role');
        const guideFields = document.getElementById('guideFields');

        function toggleGuideFields() {
            if (roleSelect.value === 'guide') {
                guideFields.style.display = 'block';
            } else {
                guideFields.style.display = 'none';
            }
        }

        roleSelect.addEventListener('change', toggleGuideFields);
        toggleGuideFields(); // Run on load in case of validation back redirections
    });
</script>
@endsection
