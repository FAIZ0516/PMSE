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
                <a href="{{ route('guide.calendar') }}" class="sidebar-link">
                    <i class="fa-solid fa-calendar-days"></i> Calendar Scheduler
                </a>
                <a href="{{ route('guide.profile.edit') }}" class="sidebar-link active">
                    <i class="fa-solid fa-id-card"></i> Profile & MOTAC
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content Area -->
    <div>
        <div class="glass-card" style="margin-bottom: 2rem;">
            <h1>Profile & MOTAC Compliance Settings</h1>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
                Manage your credentials, daily pricing tiers, and licensing validations.
            </p>

            <form action="{{ route('guide.profile.update') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="bio" class="form-label">Biography Description</label>
                    <textarea name="bio" id="bio" class="form-control" placeholder="Write a short description to market yourself..." required>{{ old('bio', $profile->bio) }}</textarea>
                </div>

                <div class="grid-2" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 0;">
                    <div class="form-group">
                        <label for="base_daily_rate" class="form-label">Base Daily Rate (RM / 8 hours)</label>
                        <input type="number" step="0.01" name="base_daily_rate" id="base_daily_rate" class="form-control" value="{{ old('base_daily_rate', $profile->base_daily_rate) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="hourly_overtime_rate" class="form-label">Hourly Overtime Rate (RM / hr)</label>
                        <input type="number" step="0.01" name="hourly_overtime_rate" id="hourly_overtime_rate" class="form-control" value="{{ old('hourly_overtime_rate', $profile->hourly_overtime_rate) }}" required>
                    </div>
                </div>

                <div class="grid-2" style="grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 0;">
                    <div class="form-group">
                        <label for="location" class="form-label">Hub Location</label>
                        <input type="text" name="location" id="location" class="form-control" value="{{ old('location', $profile->location) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="license_number" class="form-label">MOTAC License ID Code</label>
                        <input type="text" name="license_number" id="license_number" class="form-control" value="{{ old('license_number', $profile->license_number) }}" required>
                    </div>
                </div>

                <!-- Languages checkboxes -->
                <div class="form-group" style="margin-top: 1rem;">
                    <label class="form-label">Languages Spoken</label>
                    <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; background: rgba(0,0,0,0.15); padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid var(--border-glass);">
                        @php
                            $userLangs = $profile->languages ?? [];
                            $langs = ['English', 'Malay', 'Mandarin', 'Hokkien', 'Tamil'];
                        @endphp
                        @foreach($langs as $l)
                            <div style="display: flex; align-items: center; gap: 0.4rem;">
                                <input type="checkbox" name="languages[]" value="{{ $l }}" id="lang_{{ $l }}" style="accent-color: var(--primary); width:16px; height:16px;" {{ in_array($l, $userLangs) ? 'checked' : '' }}>
                                <label for="lang_{{ $l }}" style="color: var(--text-primary); cursor: pointer; font-size:0.9rem;">{{ $l }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Niches checkboxes -->
                <div class="form-group" style="margin-top: 1rem;">
                    <label class="form-label">Core Speciality Niches</label>
                    <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; background: rgba(0,0,0,0.15); padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid var(--border-glass);">
                        @php
                            $userNiches = $profile->niches ?? [];
                            $niches = ['Food', 'Nature', 'History', 'City Tours', 'Culture', 'Adventure'];
                        @endphp
                        @foreach($niches as $n)
                            <div style="display: flex; align-items: center; gap: 0.4rem;">
                                <input type="checkbox" name="niches[]" value="{{ $n }}" id="niche_{{ $n }}" style="accent-color: var(--primary); width:16px; height:16px;" {{ in_array($n, $userNiches) ? 'checked' : '' }}>
                                <label for="niche_{{ $n }}" style="color: var(--text-primary); cursor: pointer; font-size:0.9rem;">{{ $n }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="btn-primary" style="margin-top: 1rem;">
                    <i class="fa-solid fa-save"></i> Save Profile Settings
                </button>
            </form>
        </div>

        <!-- MOTAC licensing integration module card (EIF-01) -->
        <div class="glass-card" style="border-color: {{ $profile->motac_verified ? 'rgba(16, 185, 129, 0.4)' : 'rgba(244, 63, 94, 0.4)' }}">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <div style="max-width: 70%;">
                    <h2 style="font-size: 1.25rem; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                        <i class="fa-solid fa-building-columns" style="color: var(--primary);"></i> MOTAC Integration Status
                    </h2>
                    <p style="color: var(--text-secondary); font-size: 0.9rem;">
                        Under the Tourism Industry Act Malaysia, all advertising guides must verify active licensing badges. We link directly with the MOTAC databases to confirm active status.
                    </p>
                </div>
                <div>
                    @if($profile->motac_verified)
                        <div style="text-align: right;">
                            <span class="badge badge-success" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                                <i class="fa-solid fa-circle-check"></i> LICENSED & VERIFIED
                            </span>
                            <span style="display:block; font-size:0.75rem; color: var(--text-secondary); margin-top:0.25rem;">Active Badge Awarded</span>
                        </div>
                    @else
                        <form action="{{ route('guide.profile.verify') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-success">
                                <i class="fa-solid fa-shield-halved"></i> Verify with MOTAC
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            @if(!$profile->motac_verified)
                <div style="margin-top: 1.25rem; font-size: 0.85rem; color: var(--text-muted); background: rgba(0,0,0,0.1); padding: 0.75rem; border-radius: 6px; border: 1px solid var(--border-glass);">
                    <i class="fa-solid fa-circle-info"></i> <strong>Prototype Hint:</strong> To mock a successful licensing verification, enter a license code starting with <code>MOTAC</code> (e.g. <code>MOTAC-TG-2026-8899</code>) and click the verify button.
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
