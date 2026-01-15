@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/static-pages.css') }}">
@endpush

@section('content')
<div class="static-page-container">
    <h1>About TogetherWeCan</h1>

    <section class="static-section">
        <h2>Who Are We?</h2>
        <p>We are a group of 4 Informatics and Computing Engineering students of the Faculty of Engineering of the University of Porto, and TogetherWeCan was developed as a project for Databases and Web Applications Laboratory.</p>
    </section>

    <section class="static-section">
        <h2>Our Mission</h2>
        <p>TogetherWeCan is a system that can be used by generous people who want to help others, as well as by those that need help going through adverse circumstances in a trustful way.</p>
    </section>

    <section class="static-section">
        <h2>Why TogetherWeCan?</h2>
        <p>TogetherWeCan provides a trustworthy and accessible crowdfunding platform where people can safely seek or offer support for meaningful causes. The project aims to build trust in online fundraising by ensuring that campaigns are reliable, transparent, and focused on making a positive social impact.</p>
    </section>

</div>
@endsection
