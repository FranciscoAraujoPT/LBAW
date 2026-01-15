@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
@endpush

@section('content')
    <section id="profile">
        <div class="profile-title-box">
            <h1>{{ Auth::id() === $user->id ? 'My Profile' : $user->username .  "'s Profile" }}</h1>
            {{-- ADMIN BLOCK BUTTON --}}
            <div class="profile-actions">
                @auth
                    @if(Auth::id() !== $user->id)
                        <div>
                            <form action="{{ route('chats.create',  $user->id) }}" method="POST">
                                @csrf
                                <button type="submit" class=btn-icon>
                                    <img id="message_icon" src="{{ asset('icons/send.png') }}" alt="message icon">
                                </button>
                            </form>
                        </div>
                        @if(!Auth::user()->admin()->exists())
                            <button type="button" class="user-report-btn" 
                                    onclick="openReportModal('user', {{ $user->id }})"
                                    title="Report User">
                                <img src="{{ asset('icons/exclamation.png') }}" alt="!" >
                                
                            </button>
                        @endif
                    @endif
                    @if(Auth::user()->admin()->exists() && Auth::id() !== $user->id)
                        @if(in_array($user->status, ['Suspended', 'Banned']))
                            <form method="POST" action="{{ route('admin.unblock.user') }}" class="d-inline">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                <button class="btn btn-success">
                                    Unblock User
                                </button>
                            </form>
                        @else
                            <a href="{{ route('admin.block.panel', ['email' => $user->email]) }}#userBlock" class="btn btn-danger">
                                Block User
                            </a>
                        @endif
                    @endif
                @endauth
            </div>
        </div>
        <div id="profileCard">
            @include('partials.profilePhoto', ['user' => $user])
            <div class="profile-info">
                @include('partials.profileInfoCard', ['user' => $user])

            </div>
        </div>
        <div id="otherInfo">
            <div id='myCampaigns'>
                <h2>{{ Auth::id() === $user->id ? 'My Campaigns' : $user->username . "'s Campaigns" }}</h2>
                @each('partials.campaignCardProfile', $myCampaigns, 'campaign')
            </div>
            <div id='followingCampaigns'>
                <h2>{{ Auth::id() === $user->id ? 'Following Campaigns' : $user->username . " is Following" }}</h2>
                @each('partials.campaignCardProfile', $followingCampaigns, 'campaign')
            </div>
        </div>
    </section>


<div class="modal fade" id="reportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Submit a complaint</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('reports.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="report-type" name="type">
                    <input type="hidden" id="report-target-id" name="id">

                    <div class="mb-3">
                        <label class="form-label">Reason:</label>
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