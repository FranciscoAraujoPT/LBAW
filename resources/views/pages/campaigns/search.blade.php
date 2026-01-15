@extends('layouts.app')


@section('content')
    <main class="page-content">

        {{-- SEARCH TITLE --}}
        <section class="text-center mb-5">
            <h1 class="hero-title">Search Results</h1>
            @if (trim($query) != "")
            <p class="hero-subtitle">Results for: <strong>"{{ $query }}"</strong></p>
            @endif
        </section>

        {{-- SEARCH BAR + CATEGORY --}}
        @include('partials.search', ['categories' => $categories, 'q' => $query])

        {{-- CAMPAIGN RESULTS --}}
        <section>
            <h2 class="section-title">Matching Campaigns</h2>

            @if ($campaigns->count())
                <div class="campaign-grid">
                    @foreach ($campaigns as $campaign)
                        <div class="campaign-card">

                            {{-- Campaign Image --}}
                            @if ($campaign->media->isNotEmpty())
                                <img src="{{ $campaign->media->first()->media }}" alt="{{ $campaign->title }}">
                            @else
                                <img src="/images/default-placeholder.png" alt="placeholder">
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

            @else
                <p class="text-center mt-3">No campaigns found for "<strong>{{ $query }}</strong>".</p>
            @endif
        </section>

    </main>
@endsection