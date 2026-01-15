@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/static-pages.css') }}">
@endpush

@section('content')
<div class="static-page-container">
    <h1>Frequently Asked Questions</h1>

    <section class="faq-item">
        <h3>Why can't I edit the goal and deadline of my campaign, neither delete it?</h3>
        <p>Once a campaign has received contributions, its goal and deadline cannot be edited and it can't be deleted.</p>
    </section>

    <section class="faq-item">
        <h3>What happens to my data after deleting my account?</h3>
        <p>When a user account is deleted, their interactions (e.g., comments, follows) remain in the system but are anonymized.</p>
    </section>

    <section class="faq-item">
        <h3>Why do the donations have a limit?</h3>
        <p>The total amount donated for a campaign must not exceed its goal.</p>
    </section>

    <section class="faq-item">
        <h3>What happens when a campaign reaches the deadline?</h3>
        <p>The campaign is marked as expired: can't receive more donations, and is no longer accessible.</p>
    </section>
</div>
@endsection
