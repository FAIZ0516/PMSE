@extends('layouts.app')

@section('content')
<div style="margin-bottom: 3rem; text-align: center;">
    <h1 style="font-size: 2.75rem; margin-bottom: 0.5rem; font-weight: 800;">Find Licensed Malaysian Tour Guides</h1>
    <p style="color: var(--text-secondary); max-width: 650px; margin: 0 auto; font-size: 1.1rem;">
        Skip informal channels. Connect directly with MOTAC-certified local specialists, block operational dates, and get transparent pricing breakdowns.
    </p>
</div>

<!-- Search & Filtering Interface (EQ-01) -->
<div class="glass-card" style="margin-bottom: 2.5rem; padding: 1.5rem;">
    <form action="{{ route('directory') }}" method="GET" class="filter-bar">
        <div class="filter-input">
            <label class="form-label" style="font-size: 0.75rem; text-transform: uppercase;"><i class="fa-solid fa-magnifying-glass"></i> Keyword Search</label>
            <input type="text" name="search" class="form-control" placeholder="Search guide names..." value="{{ request('search') }}">
        </div>

        <div class="filter-input" style="flex: 0.8;">
            <label class="form-label" style="font-size: 0.75rem; text-transform: uppercase;"><i class="fa-solid fa-map-pin"></i> Hub Location</label>
            <select name="location" class="form-control" style="cursor: pointer;">
                <option value="">All Locations</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                @endforeach
            </select>
        </div>

        <div class="filter-input" style="flex: 0.8;">
            <label class="form-label" style="font-size: 0.75rem; text-transform: uppercase;"><i class="fa-solid fa-tags"></i> Core Niche</label>
            <select name="niche" class="form-control" style="cursor: pointer;">
                <option value="">All Niches</option>
                @foreach($allNiches as $nic)
                    <option value="{{ $nic }}" {{ request('niche') == $nic ? 'selected' : '' }}>{{ $nic }}</option>
                @endforeach
            </select>
        </div>

        <div class="filter-input" style="flex: 0.8;">
            <label class="form-label" style="font-size: 0.75rem; text-transform: uppercase;"><i class="fa-solid fa-language"></i> Language</label>
            <select name="language" class="form-control" style="cursor: pointer;">
                <option value="">All Languages</option>
                @foreach($allLanguages as $lang)
                    <option value="{{ $lang }}" {{ request('language') == $lang ? 'selected' : '' }}>{{ $lang }}</option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; align-items: flex-end; gap: 0.5rem;">
            <button type="submit" class="btn-primary" style="height: 42px; padding: 0 1.5rem;">
                <i class="fa-solid fa-sliders"></i> Filter
            </button>
            @if(request()->anyFilled(['search', 'location', 'niche', 'language']))
                <a href="{{ route('directory') }}" class="btn-secondary" style="height: 42px; padding: 0 1.25rem;">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Guide Grid Listing -->
<div class="grid-3">
    @forelse($guides as $guide)
        <div class="glass-card" style="display: flex; flex-direction: column; justify-content: space-between; position: relative;">
            
            <div>
                <!-- Top Section -->
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <div>
                        <h2 style="margin-bottom: 0.15rem; font-size: 1.35rem; display: flex; align-items: center; gap: 0.4rem; color: var(--text-primary);">
                            {{ $guide->name }}
                        </h2>
                        <div style="font-size: 0.85rem; color: var(--text-secondary); display: flex; align-items: center; gap: 0.4rem;">
                            <i class="fa-solid fa-map-marker-alt" style="color: var(--primary);"></i> {{ $guide->guideProfile->location }}
                        </div>
                    </div>
                    <div>
                        @if($guide->guideProfile->verified_badge)
                            <span class="badge badge-success" title="Ministry of Tourism, Arts and Culture Verified">
                                <i class="fa-solid fa-circle-check"></i> MOTAC
                            </span>
                        @else
                            <span class="badge badge-pending" title="Licensing Verification Pending">
                                <i class="fa-solid fa-spinner fa-spin-slow"></i> Pending
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Languages & Bio -->
                <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 1.25rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; height: 4.2em;">
                    {{ $guide->guideProfile->bio }}
                </p>

                <!-- Languages Row -->
                <div style="margin-bottom: 1rem; font-size: 0.85rem; color: var(--text-muted);">
                    <strong>Languages:</strong> 
                    {{ is_array($guide->guideProfile->languages) ? implode(', ', $guide->guideProfile->languages) : 'English' }}
                </div>

                <!-- Niches Badges -->
                <div style="display: flex; gap: 0.4rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
                    @if(is_array($guide->guideProfile->niches))
                        @foreach($guide->guideProfile->niches as $niche)
                            <span class="badge badge-info" style="font-size: 0.7rem; background: rgba(6, 182, 212, 0.08);">
                                {{ $niche }}
                            </span>
                        @endforeach
                    @else
                        <span class="badge badge-info" style="font-size: 0.7rem;">City Tours</span>
                    @endif
                </div>
            </div>

            <!-- Pricing & Action footer -->
            <div style="border-top: 1px solid var(--border-glass); padding-top: 1.25rem; margin-top: 1rem; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); font-weight: 600;">Daily Rate</div>
                    <div style="font-size: 1.35rem; font-weight: 700; color: var(--accent-cyan);">
                        RM {{ number_format($guide->guideProfile->base_daily_rate, 0) }}
                    </div>
                </div>
                <div style="text-align: right;">
                    <!-- Ratings block -->
                    <div style="display: flex; align-items: center; justify-content: flex-end; gap: 0.3rem; margin-bottom: 0.4rem;">
                        <i class="fa-solid fa-star" style="color: var(--accent-amber); font-size: 0.85rem;"></i>
                        <span style="font-weight: 700; font-size: 0.9rem; color: var(--text-primary);">
                            {{ $guide->average_rating > 0 ? $guide->average_rating : 'New' }}
                        </span>
                        @if($guide->reviews->count() > 0)
                            <span style="color: var(--text-muted); font-size: 0.8rem;">({{ $guide->reviews->count() }})</span>
                        @endif
                    </div>
                    <a href="{{ route('guide.profile', $guide->id) }}" class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                        View & Book <i class="fa-solid fa-arrow-right" style="font-size:0.75rem;"></i>
                    </a>
                </div>
            </div>

        </div>
    @empty
        <div class="glass-card" style="grid-column: 1 / -1; text-align: center; padding: 4rem;">
            <i class="fa-solid fa-face-frown" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
            <h2>No guides match your search parameters</h2>
            <p style="color: var(--text-secondary); margin-top: 0.5rem;">Try resetting your filters or adjusting keyword values.</p>
        </div>
    @endforelse
</div>
@endsection
