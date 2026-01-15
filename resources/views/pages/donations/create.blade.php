@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/donation.css') }}">
@endpush

@php
    $remaining = max($campaign->goal - $campaign->raised, 0);
@endphp

@section('content')
<div class="donation-container">
    <h1 class="auth-title">Make a Donation for {{ $campaign->title }}</h1>
    
    <div class="donation-card">
        
        <p class="goal-info">
            Campaign Goal: {{ number_format($campaign->goal, 0, ',', '.') }}€
        </p>
        <p class="goal-info2">
            Amount Raised: {{ number_format($campaign->raised, 0, ',', '.') }}€
        </p>

        <form method="POST" action="{{ route('donations.store', $campaign) }}">
            @csrf
            
            <label for="value">Quantity (€)</label>
            <input
                id="value"
                type="number"
                name="value"
                value="{{ old('value', min(5, $remaining)) }}" 
                required
                min="0.01"
                max="{{$remaining}}"
                step="0.01"
                placeholder="Ex: 5, 10.50, 20"
            >
            <small class="text-muted">
                You can donate up to {{ number_format($remaining, 2) }}€
            </small>

            
            @error('value')
                <p class="error" role="alert">{{ $message }}</p>
            @enderror

            <label class="form-label">
                <span class="help-icon" title="Visible donations show your name publicly. Anonymous donations hide it, but the campaign owner is still notified about the donation.">ⓘ</span>
                Donation Type:
            </label>

            <div class="donation-type-wrapper">
                <label class="donation-type-option">
                    <input type="radio" name="type" value="Visible" {{ old('type', 'Visible') == 'Visible' ? 'checked' : '' }}>
                    <span>Visible</span>
                </label>

                <label class="donation-type-option">
                    <input type="radio" name="type" value="Anonymous" {{ old('type') == 'Anonymous' ? 'checked' : '' }}>
                    <span>Anonymous</span>
                </label>
            </div>
            
            @error('type')
                <p class="error" role="alert">{{ $message }}</p>
            @enderror

            <button type="submit" class="button donate-submit-btn">
                Contribute
            </button>
        </form>
    </div>
</div>
@endsection