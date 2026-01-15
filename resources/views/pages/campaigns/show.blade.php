@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/campaigns.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/campaign.js') }}"></script>
@endpush

@section('content')
    <div class="campaign-page">

        {{-- Top Bar --}}
        <div class="campaign-topbar">
            <a href="{{ route('campaigns.index') }}" class="back-link">Back</a>
        </div>

        <div id="campaign-data" data-id="{{ $campaign->id }}"></div>

        <div class="campaign-box">
            {{-- Campaign Title & Followers --}}
            <div class="campaign-title-box">
                <div class="campaign-title-sub-box">
                    <div>
                        <h1 class="campaign-title" id="title-display">{{ $campaign->title }}</h1>
                        <input type="text" id="title-input" class="form-control d-none" value="{{ $campaign->title }}">
                        <p id ="followers-count" class="followers-count">{{ $campaign->followers()->count() }} Followers</p>
                    </div>
                    @if($campaign->status !== 'Active')
                        <span class="text-danger campaign-text-status">{{ $campaign->status }}</span>
                    @endif
                    @auth
                        @if(Auth::id() === $campaign->id_user)
                            <div class="owner-buttons">
                                <div class="campaign-actions mb-3">
                                    <button id="edit-btn" class="action-btn btn btn-primary">Edit</button>
                                    <button id="cancel-btn" class="action-btn btn d-none">Cancel</button>
                                    <button id="save-btn" class="action-btn btn btn-success d-none">Save Changes</button>
                                    <input id="can-edit-goal" type="checkbox" class="d-none" @if($campaign->raised == 0) checked @endif>
                                </div>

                                @if($campaign->raised == 0)
                                    <form action="{{ route('campaigns.destroy', $campaign->id) }}" method="POST" class="delete-campaign-form"
                                        id="delete-campaign-button">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this campaign?')">
                                            Delete </button>
                                    </form>
                                @endif
                            </div>
                        @elseif ($campaign->status === 'Active' && !Auth::user()->admin()->exists())
                            <button class="follow-btn" id="follow-btn"
                                data-following="{{ auth()->user()->followingCampaigns()->where('id_campaign', $campaign->id)->exists() ? '1' : '0' }}"
                                data-id="{{ $campaign->id }}">
                                {{ Auth::user()->followingCampaigns()->where('id_campaign', $campaign->id)->exists() ? 'Unfollow' : 'Follow' }}
                            </button>
                            <button type="button" class="campaign-report-btn" 
                                onclick="openReportModal('campaign', {{ $campaign->id }})"
                                title="Report Campaign">
                            <img src="{{ asset('icons/exclamation.png') }}" alt="!" >

                        @endif
                    @endauth
                </div>
                @auth
                    @if(Auth::user()->admin()->exists())

                        @if(in_array($campaign->status, ['Suspended', 'Banned']))
                            <form method="POST" action="{{ route('admin.unblock.campaign') }}" class="d-inline">
                                @csrf
                                <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">
                                <button type="submit" class="btn btn-success">
                                    Unblock Campaign
                                </button>
                            </form>
                        @else
                            <button class="btn btn-danger">
                                <a href="{{ route('admin.block.panel', ['campaign_id' => $campaign->id]) }}#campaignBlock">
                                    Block Campaign
                                </a>
                            </button>
                        @endif
                    @endif
                @endauth
            </div>
            <div class="campaign-layout">
                {{-- LEFT COLUMN --}}
                    <div class="left-section">
                        <div class="campaign-image-box">
                            @if ($campaign->media->isNotEmpty())
                                <div id="campaignCarousel-{{ $campaign->id }}" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        @foreach ($campaign->media as $index => $media)
                                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                        
                                                @if (Str::endsWith($media->media, ['.mp4','.mov','.avi']))
                                                    <video class="d-block w-100" controls>
                                                        <source src="{{ Str::startsWith($media->media, ['http://', 'https://']) ? $media->media : asset('storage/' . $media->media) }}" type="video/mp4" alt="Campaign media {{ $index + 1 }}">
                                                    </video>
                                                @else
                                                    <img src="{{ Str::startsWith($media->media, ['http://', 'https://']) ? $media->media : asset('storage/' . $media->media) }}" class="d-block w-100" alt="Campaign media {{ $index + 1 }}">
                                                @endif

                                                @auth
                                                    @if (Auth::id() === $campaign->id_user)
                                                        <form action="{{ route('campaigns.media.destroy', $media) }}" method="POST" class="carousel-remove-form">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2"> Remove </button>
                                                        </form>
                                                    @endif
                                                @endauth
                                            </div>
                                        @endforeach
                                    </div>

                                    @if($campaign->media->count() > 1)
                                        <button class="carousel-control-prev" type="button" data-bs-target="#campaignCarousel-{{ $campaign->id }}" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon"></span>
                                            <span class="visually-hidden">Previous</span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#campaignCarousel-{{ $campaign->id }}" data-bs-slide="next">
                                            <span class="carousel-control-next-icon"></span>
                                            <span class="visually-hidden">Next</span>
                                        </button>
                                    @endif
                                </div>

                            @else
                                <div class="placeholder-img">No Campaign Media</div>
                            @endif
                            @auth
                                @if (Auth::id() === $campaign->id_user)
                                    <form action="{{ route('campaigns.media.store', $campaign->id) }}" method="POST" enctype="multipart/form-data" class="add-media-form mt-4">
                                        @csrf
                                        <label for="new-media" class="form-label fw-bold">Add Media</label>
                                        <input type="file" name="media" id="new-media" class="form-control" required accept="image/*,video/*">

                                        @error('media')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                        <button type="submit" class="btn btn-primary btn-sm">Upload</button>
                                    </form>
                                @endif
                            @endauth

                        </div>

                        <div id="small-desc-container" class="d-none">
                            <label for="small-desc-input">Small Description</label>
                            <textarea id="small-desc-input" class="form-control edit-input mb-3">{{ $campaign->small_description }}</textarea>
                        </div>
                    </div>
                    {{-- RIGHT SIDEBAR --}}
                    <div class="right-section">
                        <!-- Donation Summary -->
                        <div class="stats-box">
                            <div class="money-row">
                                <div class="money-left">
                                    <div class="raised-amount">€{{ number_format($campaign->raised, 2, ".", " ") }} raised</div>
                                    <div class="goal-small" id="goal-display">GOAL: €{{ number_format($campaign->goal, 2, ".", " ") }}</div>
                                    <input type="number" id="goal-input" class="form-control edit-input d-none mb-3"
                                        value="{{ $campaign->goal }}" min="1">
                                    <div class="donation-count">DONATIONS: {{ $campaign->donations->count() ?? 0 }}</div>
                                </div>

                                <div class="progress-circle">
                                    <span>
                                        {{ round(($campaign->raised / max($campaign->goal, 1)) * 100) }}%
                                    </span>
                                </div>
                            </div>

                            <div class="days-left" id="expiry-display">{{ round(now()->diffInDays($campaign->expiry_date)) }} days left
                            </div>
                            <input type="date" id="expiry-input" class="form-control edit-input d-none mb-3" min="{{ date('Y-m-d') }}"
                                value="{{ \Carbon\Carbon::parse($campaign->expiry_date)->format('Y-m-d') }}">

                            @auth
                                @if (Auth::id() !== $campaign->id_user && $campaign->goal > $campaign->raised && $campaign->expiry_date >= date('Y-m-d') && !Auth::user()->admin()->exists())
                                    <a href="{{ route('donations.create', $campaign) }}" class="donate-btn">Make a Donation</a>
                                @endif
                            @else
                                <p class="text-muted mt-2">Do you want to contribute to this campaign? You must <a
                                        href="{{ route('login') }}">log in</a> to make a donation.</p>
                            @endauth


                        </div>

                        <div class="supporters-box">
                            <h2>Supporters</h2>

                            @forelse ($donations as $donation)
                                <div class="supporter">
                                    <div class="avatar"></div>
                                    <div class="supporter-info">
                                        @if ($donation->type === 'Anonymous')
                                            <strong>Anonymous</strong>
                                        @else
                                            <a href="{{ route('users.show', $donation->user->id) }}" class="user-link">
                                                <strong>{{ $donation->user->username }}</strong>
                                            </a>
                                        @endif
                                        <div class="amount">+€{{ number_format($donation->value, 2, ".", " ") }}</div>
                                    </div>
                                </div>
                                <span class="support-time">
                                    {{ \Carbon\Carbon::parse($donation->date)->diffForHumans() }}
                                </span>
                            @empty
                                <p>No donations yet.</p>
                            @endforelse
                        </div>
                    </div>
                    {{-- About Section --}}
                    <div class="about-box">
                        <div class="about-author-row">
                            <a href="{{ route('users.show', $campaign->user->id) }}" class="user-link">
                                <div class="about-avatar">
                                    @if ($campaign->user->profile_picture)
                                        <img src="{{ asset($campaign->user->profile_picture) }}" alt="avatar">
                                    @else
                                        <div class="avatar-placeholder"></div>
                                    @endif
                                </div>
                            </a>

                            <div class="about-username">
                                <a href="{{ route('users.show', $campaign->user->id) }}" class="user-link">
                                    <strong>{{ $campaign->user->username ?? 'Unknown' }}</strong>
                                </a><br>
                                <span class="post-date">created on {{ $campaign->post_date }}</span>
                            </div> 
                        </div>
                        <hr>
                        <h3>About the campaign</h3>

                        <div id="long-desc-display" class="about-text collapsed">{{ $campaign->long_description }}</div>
                        <textarea id="long-desc-input" class="form-control edit-input d-none mb-3">{{ $campaign->long_description }}</textarea>

                        <button id="read-more-btn" class="read-more-link" style="display:none;">
                            Read more
                        </button>

                    </div>

                    <div class="updates-box">
                        <h3>Campaign Updates</h3>

                        @auth
                            @if(Auth::id() === $campaign->id_user)
                                <form action="{{ route('campaigns.updates.store', $campaign->id) }}" method="POST" class="add-update-form">
                                    @csrf
                                    <h4>Add New Update</h4>

                                    <input type="text" name="title" class="form-control" placeholder="Update title" required value="{{ old('title') }}">

                                    @error('title')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror

                                    <textarea name="description" class="form-control mt-2" placeholder="Write your update..." rows="4" required>{{ old('description') }}</textarea>

                                    @error('description')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror

                                    @error('create')
                                        <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                    <button class="btn btn-primary mt-2">Post Update</button>
                                </form>
                                <hr>
                            @endif
                        @endauth

                        @forelse ($campaign->updates as $update)
                            @include('partials.campaigns.individual_update_display', ['update' => $update])
                        @empty
                            <p class="text-muted">No updates yet.</p>
                        @endforelse
                    </div>


                    {{-- Comments --}}
                    <div class="comments-box">
                        <h3>Comments</h3>
                        @auth
                            @if($campaign->id_user !== Auth::id() && $campaign->status === 'Active')
                                <form action="{{ route('comments.store', $campaign->id) }}" method="POST" class="mt-3">
                                    @csrf
                                    <textarea name="text" class="form-control" rows="3" placeholder="Write a comment..."
                                        required></textarea>
                                    <div class="post-comment-box">
                                        <button class="btn btn-primary mt-2">Post Comment</button>
                                    </div>
                                </form>
                            @endif
                        @else
                            <p class="text-muted mt-2">You must <a href="{{ route('login') }}">log in</a> to post a comment.</p>
                        @endauth

                        @forelse ($comments as $comment)
                            <div class="comment-row">
                                {{-- Avatar --}}
                                <a href="{{ route('users.show', $comment->user->id) }}" class="user-link">
                                    <div class="comment-avatar">
                                        @if ($comment->user->profile_picture)
                                            <img src="{{ asset($comment->user->profile_picture) }}" alt="avatar">
                                        @else
                                            <div class="avatar-placeholder"></div>
                                        @endif
                                    </div>
                                </a>

                                {{-- Comment Content --}}
                                <div class="comment-content">
                                    <div class="comment-title-box">
                                        <a href="{{ route('users.show', $comment->user->id) }}" class="user-link">
                                            <strong>{{ $comment->user->username }}</strong>
                                        </a>
                                        @auth
                                            @if (Auth::id() === $comment->id_user)
                                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="comment-delete-btn">Delete</button>
                                                    @error('destroy')
                                                        <p class="text-danger">{{ $message }}</p>
                                                    @enderror
                                                </form>
                                            @elseif(Auth::user()->admin()->exists())
                                                @if($comment->status === 'Deleted')
                                                    <form method="POST" action="{{ route('admin.unblock.comment') }}" class="d-inline">
                                                        @csrf
                                                        <input type="hidden" name="comment_id" value="{{ $comment->id }}">
                                                        <button class="comment-block-btn text-success">
                                                            Unblock
                                                        </button>
                                                    </form>
                                                @else
                                                    <button class="comment-block-btn text-danger">
                                                        <a href="{{ route('admin.block.panel', ['comment_id' => $comment->id]) }}#commentBlock" class="text-danger">
                                                            Block
                                                        </a>
                                                    </button>
                                                @endif
                                            @else
                                                {{-- BOTÃO DE REPORT AQUI (Para users comuns que não são donos do comentário) --}}
                                                <button type="button" class="comment-report-btn" 
                                                    onclick="openReportModal('comment', {{ $comment->id }})"
                                                    title="Report Comment">
                                                    <img src="{{ asset('icons/exclamation.png') }}" alt="!" >
                                                </button>
                                            @endif

                                        @endauth
                                    </div>

                                    <p>{{ $comment->text }}</p>

                                    <div class="comment-meta">
                                        <span class="time">
                                            {{ \Carbon\Carbon::parse($comment->date)->diffForHumans() }}
                                        </span>
                                    </div>

                                    
                                </div>

                            </div>
                        @empty
                            <p>No comments yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

<div class="modal fade" id="reportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Submeter Denúncia</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('reports.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="report-type" name="type">
                    <input type="hidden" id="report-target-id" name="id">

                    <div class="mb-3">
                        <label class="form-label">Motivo:</label>
                        <textarea class="form-control" name="reason" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Enviar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

<script src="{{ asset('js/campaign.js') }}" defer></script>