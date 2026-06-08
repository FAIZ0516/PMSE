@extends('layouts.app')

@section('content')
<div class="glass-card" style="margin-bottom: 2rem;">
    <h1>Travel Agent Dashboard</h1>
    <p style="color: var(--text-secondary);">
        Configure upfront package split commission percentages and retail shopping sales commission agreements directly with independent tour guides.
    </p>
</div>

<div class="grid-sidebar" style="grid-template-columns: 380px 1fr; gap: 2rem;">
    
    <!-- Left Column: Submit Upfront Agreement Form (EI-03) -->
    <div>
        <div class="glass-card" style="border-color: rgba(99, 102, 241, 0.3);">
            <h2 style="font-size: 1.25rem; margin-bottom: 1rem; border-bottom: 1px solid var(--border-glass); padding-bottom: 0.5rem; color: var(--text-primary);">
                <i class="fa-solid fa-file-signature" style="color: var(--primary);"></i> Form Commission splits
            </h2>

            <form action="{{ route('agreements.create') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="guide_id" class="form-label">Select Licensed Tour Guide</label>
                    <select name="guide_id" id="guide_id" class="form-control" required style="cursor: pointer;">
                        <option value="">Select guide...</option>
                        @foreach($guides as $g)
                            <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->guideProfile->location }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="package_split_percentage" class="form-label">Agent Package Split Cut (%)</label>
                    <input type="number" step="0.1" name="package_split_percentage" id="package_split_percentage" class="form-control" min="0" max="100" value="10.0" required>
                    <span style="font-size: 0.75rem; color: var(--text-muted);">Travel agent percentage cut of the base daily fee rate.</span>
                </div>

                <div class="form-group">
                    <label for="retail_commission_percentage" class="form-label">Agent Retail/Sales Split Cut (%)</label>
                    <input type="number" step="0.1" name="retail_commission_percentage" id="retail_commission_percentage" class="form-control" min="0" max="100" value="15.0" required>
                    <span style="font-size: 0.75rem; color: var(--text-muted);">Travel agent percentage cut of retail shop commissions.</span>
                </div>

                <div class="form-group">
                    <label for="notes" class="form-label">Agreement Specifications</label>
                    <textarea name="notes" id="notes" class="form-control" placeholder="Specify retail shops list or custom tour terms..."></textarea>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; padding: 0.8rem; margin-top: 1rem;">
                    <i class="fa-solid fa-lock"></i> Submit & Lock Split
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: Active Agreements Log -->
    <div>
        <div class="glass-card">
            <h2 style="font-size: 1.35rem; margin-bottom: 1rem;"><i class="fa-solid fa-folder-open"></i> Relational Commission Agreements Table (ILF-03)</h2>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tour Guide</th>
                            <th>Package Split (Agent/Guide)</th>
                            <th>Retail Split (Agent/Guide)</th>
                            <th>Notes</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($agreements as $ag)
                            <tr>
                                <td>
                                    <strong>{{ $ag->guide->name }}</strong>
                                    <span style="display:block; font-size:0.75rem; color:var(--text-secondary);">
                                        Lic: {{ $ag->guide->guideProfile->license_number }}
                                    </span>
                                </td>
                                <td>
                                    <span style="color: var(--accent-cyan); font-weight:700;">{{ round($ag->package_split_percentage) }}% / {{ 100 - round($ag->package_split_percentage) }}%</span>
                                </td>
                                <td>
                                    <span style="color: var(--accent-emerald); font-weight:700;">{{ round($ag->retail_commission_percentage) }}% / {{ 100 - round($ag->retail_commission_percentage) }}%</span>
                                </td>
                                <td>
                                    <span style="font-size: 0.85rem; color: var(--text-secondary);" title="{{ $ag->notes }}">
                                        {{ $ag->notes ? \Illuminate\Support\Str::limit($ag->notes, 30) : 'Standard Terms' }}
                                    </span>
                                </td>
                                <td>
                                    @if($ag->status === 'active')
                                        <span class="badge badge-success">Active / Locked</span>
                                    @else
                                        <span class="badge badge-danger">Terminated</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                                    No commission agreement records locked yet. Form splits on the left.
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
