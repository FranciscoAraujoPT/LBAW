@extends('layouts.app')


@section('content')
    <div class="page-content">

        {{-- HERO SECTION --}}
        <section class="text-center mb-5">
            <h1 class="hero-title">{{ $motivational_message['title'] }}</h1>
            <p class="hero-subtitle">{{ $motivational_message['subtitle'] }}</p>

            <div class="hero-buttons">
                <a href="{{ route('campaigns.create') }}" class="btn-primary">Start a Campaign</a>
                @if($randomCampaign)
                    <a href="{{ route('campaigns.show', $randomCampaign->id) }}" class="btn-secondary">Support a Cause</a>
                @endif
            </div>
        </section>

        {{-- SEARCH --}}
        @include('partials.search', ['categories' => $categories, 'q' => ''])

        {{-- CAMPAIGN GRID --}}
        <section>
            <h2 class="section-title">Campaigns in Progress</h2>

            <div class="campaign-grid">
                @foreach ($campaigns as $campaign)
                    <div class="campaign-card">

                        {{-- Campaign Image --}}
                        @if ($campaign->media->isNotEmpty())
                            @if (Str::endsWith($campaign->media->first()->media, ['.mp4','.mov','.avi']))
                                <video class="d-block w-100 h-50" controls>
                                    <source src="{{ Str::startsWith($campaign->media->first()->media, ['http://', 'https://']) ? $campaign->media->first()->media : asset('storage/' . $campaign->media->first()->media) }}" type="video/mp4">
                                </video>
                            @else
                                <img src="{{ Str::startsWith($campaign->media->first()->media, ['http://', 'https://']) ? $campaign->media->first()->media : asset('storage/' . $campaign->media->first()->media) }}" class="d-block w-100" alt="{{ $campaign->title }} media">
                            @endif
                        @else
                            <img src="/images/campaign_placeholder.jpg" alt="placeholder image">
                        @endif

                        {{-- Category Badge(s) --}}
                        <div class="category-badges">
                            @foreach ($campaign->categories as $cat)
                                <span class="badge-blue">{{ $cat->name }}</span>
                            @endforeach
                        </div>

                        {{-- Card Body --}}
                        <div class="campaign-card-body">
                            <h4 class="campaign-title-card">{{ $campaign->title }}</h4>
                            <p class="campaign-desc">{{ Str::limit($campaign->small_description, 120) }}</p>

                            {{-- Progress --}}
                            <p class="raised-text">
                                <strong>€{{ number_format($campaign->raised, 2) }}</strong>
                                raised / €{{ number_format($campaign->goal, 2) }} goal
                            </p>

                            <div class="progress-bar-wrapper">
                                @php
                                    $percentage = min(100, ($campaign->raised / $campaign->goal) * 100);
                                @endphp
                                <div class="progress-bar-green" style="width: {{ $percentage }}%;"></div>
                            </div>

                            {{-- Footer --}}
                            <div class="campaign-footer">
                                <span class="author-text">Author: {{ $campaign->user->username }}</span>
                                <span class="days-left-text">{{ round(now()->diffInDays($campaign->expiry_date)) }} days
                                    left</span>
                            </div>

                            {{-- View Details --}}
                            <a href="{{ route('campaigns.show', $campaign->id) }}" class="btn-primary card-btn">View Details</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination-wrapper">
                {{ $campaigns->appends(request()->query())->links() }}
            </div>
        </section>

        {{-- BOTTOM CTA --}}
        <section class="cta-section d-none">
            <h2 class="section-title">Start your fundraising journey</h2>

            <div class="cta-grid">
                <div class="cta-box">Create a Campaign</div>
                <div class="cta-box">Share</div>
                <div class="cta-box">Get Support</div>
            </div>
        </section>

    </div>
@endsection