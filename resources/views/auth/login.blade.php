@extends('layouts.app')

@section('content')
<div style="max-width: 450px; margin: 4rem auto;">
    <div class="glass-card">
        <h2 style="text-align: center; font-weight: 800; margin-bottom: 0.5rem;">Welcome Back</h2>
        <p style="text-align: center; color: var(--text-secondary); margin-bottom: 2rem; font-size: 0.95rem;">
            Log in to manage bookings, track schedules, or lock agreements.
        </p>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="e.g. zaki@guide.tgms" required value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Input security key" required>
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem; margin-top: 1.5rem; margin-bottom: 1.5rem;">
                <input type="checkbox" name="remember" id="remember" style="accent-color: var(--primary); width: 16px; height: 16px;">
                <label for="remember" class="form-label" style="margin-bottom: 0; cursor: pointer; user-select: none;">Remember this device</label>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; padding: 0.8rem;">
                <i class="fa-solid fa-right-to-bracket"></i> Authenticate
            </button>
        </form>

        <div style="margin-top: 2rem; text-align: center; font-size: 0.9rem; color: var(--text-secondary);">
            Don't have an account? 
            <a href="{{ route('register') }}" style="color: var(--primary); text-decoration: none; font-weight: 600;">Register here</a>
        </div>
    </div>

    <!-- Quick Credentials Helper for Prototype validation -->
    <div class="glass-card" style="margin-top: 1.5rem; padding: 1.25rem; background: rgba(99, 102, 241, 0.05); font-size: 0.85rem; border-color: rgba(99, 102, 241, 0.2);">
        <strong style="color: #a5b4fc; display: block; margin-bottom: 0.5rem;"><i class="fa-solid fa-key"></i> Prototype Demo Credentials:</strong>
        <ul style="list-style-type: none; padding-left: 0; display: flex; flex-direction: column; gap: 0.4rem;">
            <li><strong>Tour Guide (Verified):</strong> <code style="color: var(--accent-cyan);">zaki@guide.tgms</code> (pw: <code style="color: var(--accent-cyan);">password</code>)</li>
            <li><strong>Tour Guide (Unverified):</strong> <code style="color: var(--accent-cyan);">ravi@guide.tgms</code> (pw: <code style="color: var(--accent-cyan);">password</code>)</li>
            <li><strong>Travel Agent:</strong> <code style="color: var(--accent-cyan);">borneo@agent.tgms</code> (pw: <code style="color: var(--accent-cyan);">password</code>)</li>
            <li><strong>Tourist / Traveler:</strong> <code style="color: var(--accent-cyan);">john@traveler.tgms</code> (pw: <code style="color: var(--accent-cyan);">password</code>)</li>
        </ul>
    </div>
</div>
@endsection
