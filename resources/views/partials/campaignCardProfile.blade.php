@php
    $progress = ($campaign->goal > 0)
        ? round(($campaign->raised / $campaign->goal) * 100)
        : 0;

    // 2. Define o link (editar se for sua, ver se estiver apenas a seguir)
    $isOwner = Auth::check() && (Auth::id() === $campaign->user_id);

    // Define o texto e a rota do link
    if ($isOwner) {
        $linkText = '[edit campaign]';
        $route = route('campaigns.show', $campaign);
    } else {
        $linkText = '[view campaign]';
        $route = route('campaigns.show', $campaign);
    }
@endphp

<div class="follow-campaign-card {{ $campaign->status !== 'Active' ? 'campaign-blocked' : '' }}">

    <div class="campaign-details">
        <h3 class="campaign-title">
            {{ $campaign->title }}
        </h3>

        <p class="campaign-line">
            <strong>Goal:</strong> €{{ number_format($campaign->goal, 0, ',', '.') }}
        </p>

        <p class="campaign-line">
            <strong>Raised:</strong> €{{ number_format($campaign->raised, 0, ',', '.') }}
        </p>

        <p class="campaign-line">
            <strong>Expiry:</strong> {{ $campaign->expiry_date }} 
            @if (round(now()->diffInDays(date: $campaign->expiry_date)) < 0) 
            [EXPIRED]
            @endif
        </p>

        @if($campaign->status === 'Suspended')
            <p class="text-danger mt-2">
                <strong>This campaign is currently Suspended.</strong>
            </p>
        @elseif ($campaign->status === 'Banned')
            <p class="text-danger mt-2">
                <strong>This campaign is currently Banned.</strong>
            </p>
        @endif
    </div>

    <div class="progress-wrapper text-center">
        @if($campaign->status === 'Banned' && !Auth::user()->admin()->exists())
            <span class="text-muted">Unavailable</span>
        @else
            <a href="{{ $route }}" class="progress-link">{{ $linkText }}</a>
        @endif

        <div class="progress-circle">
            <span>{{ $progress }}%</span>
        </div>
    </div>
</div>