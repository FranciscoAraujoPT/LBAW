@extends('layouts.app')


@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin.js') }}" defer></script>
@endpush

@section('content')
    <div class="admin-container">
        <button id="adminHamburger" class="admin-hamburger">
            ☰ Admin Menu
        </button>
        <div class="admin-menu">
            <h2>Admin Panel</h2>
            <button type="button" id="upgradeModeBtn" class="button">
                Upgrade To Admin
            </button>

            <button type="button" id="destroyModeBtn" class="button">
                Make an admin a regular user
            </button>

            <button type="button" id="ReportUserModeBtn" class="button">
                Reports on Users
            </button>

            <button type="button" id="ReportCampaignModeBtn" class="button">
                Reports on Campaigns
            </button>

            <button type="button" id="ReportCommentModeBtn" class="button">
                Reports on Comments
            </button>

            <button type="button" id="BlockModeBtn" class="button">
                Block Content
            </button>
        </div>

        <div class="admin-content" data-active-mode="{{ session('activeMode', '') }}"
            data-active-tab="{{ session('activeTab', '') }}">


            <div id="upgradeMode">
                <form method="POST" action="{{ route('admin.upgrade') }}">

                    @csrf
                    <h1 class="auth-title">Upgrade an user to admin</h1>


                    <label for="email">E-mail of the user</label>
                    <input id="email" name="email" type="email" required autofocus inputmode="email" autocomplete="email">

                    @if(session('success'))
                        <div>
                            <span class="sucess">{{ session('success') }}</span>
                        </div>
                    @endif


                    @if(session('error'))
                        <div>
                            <span class="error">{{ session('error') }}</span>
                        </div>
                    @endif

                    <button type="submit">
                        Upgrade
                    </button>
                </form>
            </div>

            <div id="destroyMode" style="display: none;">
                <form method="POST" action="{{ route('admin.destroy') }}">
                    @method('DELETE')
                    @csrf
                    <h1 class="auth-title">Make an admin a regular user</h1>


                    <label for="email">E-mail of the admin</label>
                    <input id="email" name="email" type="email" required autofocus inputmode="email" autocomplete="email">

                    @if(session('success2'))
                        <div>
                            <span class="sucess">{{ session('success2') }}</span>
                        </div>
                    @endif


                    @if(session('error2'))
                        <div>
                            <span class="error">{{ session('error2') }}</span>
                        </div>
                    @endif

                    <button type="submit">
                        Submit
                    </button>

                </form>
            </div>

            <div id="ReportUserMode" style="display:none">
                @if(session('success'))
                    <div class="alert alert-success flash-message">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger flash-message">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                <button type="button" id="PendingReportUserModeBtn" class="buttons" class="btn">Pending Reports</button>
                <button type="button" id="ResolvedReportUserModeBtn" class="buttons" class="btn">Resolved Reports</button>
                <div id="PendingReportUserMode" style="display:none">
                    @each('partials.reportUserPendingCard', $reportsUserPending, 'userreport')
                </div>
                <div id="ResolvedReportUserMode" style="display:none">
                    @each('partials.reportUserResolvedCard', $reportsUserResolved, 'userreport')
                </div>
            </div>

            <div id="ReportCampaignMode" style="display:none">
                @if(session('success'))
                    <div class="alert alert-success flash-message">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger flash-message">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                <button type="button" id="PendingReportCampaignModeBtn" class="buttons">Pending Reports</button>
                <button type="button" id="ResolvedReportCampaignModeBtn" class="buttons">Resolved Reports</button>
                <div id="PendingReportCampaignMode" style="display:none">
                    @each('partials.reportCampaignPendingCard', $reportsCampaignPending, 'campaignreport')
                </div>
                <div id="ResolvedReportCampaignMode" style="display:none">
                    @each('partials.reportCampaignResolvedCard', $reportsCampaignResolved, 'campaignreport')
                </div>
            </div>


            <div id="ReportCommentMode" style="display:none">
                @if(session('success'))
                    <div class="alert alert-success flash-message">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger flash-message">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                <button type="button" id="PendingReportCommentModeBtn" class="buttons" class="btn">Pending Reports</button>
                <button type="button" id="ResolvedReportCommentModeBtn" class="buttons" class="btn">Resolved
                    Reports</button>
                <div id="PendingReportCommentMode" style="display:none">
                    @each('partials.reportCommentPendingCard', $reportsCommentPending, 'commentreport')
                </div>
                <div id="ResolvedReportCommentMode" style="display:none">
                    @each('partials.reportCommentResolvedCard', $reportsCommentResolved, 'commentreport')
                </div>
            </div>
            <div id="BlockMode" style="display:none">

                <h2 class="mb-4">Admin – Block Management</h2>

                @if(session('success'))
                    <div class="alert alert-success flash-message">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger flash-message">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <ul class="nav nav-tabs" id="blockTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#userBlock">Block User</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#campaignBlock">Block Campaign</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#commentBlock">Block Comment</a>
                    </li>
                </ul>

                <div class="tab-content mt-4">

                    <!-- USER BLOCK TAB -->
                    <div class="tab-pane fade show active" id="userBlock">
                        <h4>Block a User</h4>

                        <form action="{{ route('admin.block.user') }}" method="POST">
                            @csrf
                            <label>User Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $prefillUserEmail ?? '' }}"
                                required>

                            <label class="mt-3">Reason</label>
                            <textarea name="reason" class="form-control" required></textarea>

                            <label class="mt-3">Permanent Block?</label>
                            <select name="is_permanent" class="form-control">
                                <option value="1">Yes (Permanent)</option>
                                <option value="0">No (Temporary)</option>
                            </select>

                            <label class="mt-3">End Date (if temporary)</label>
                            <input type="date" name="end_date" class="form-control">
                            <input type="hidden" name="active_tab" value="userBlock">
                            <input type="hidden" name="report_id" value="{{ request('report_id') }}">

                            <button class="btn btn-danger mt-4">Block User</button>
                        </form>
                    </div>

                    <!-- CAMPAIGN BLOCK TAB -->
                    <div class="tab-pane fade" id="campaignBlock">
                        <h4>Block a Campaign</h4>

                        <form action="{{ route('admin.block.campaign') }}" method="POST">
                            @csrf

                            <label>Campaign ID</label>
                            <input type="number" name="campaign_id" class="form-control"
                                value="{{  $prefillCampaignId ?? '' }}" required>

                            <label class="mt-3">Reason</label>
                            <textarea name="reason" class="form-control" required></textarea>

                            <label class="mt-3">Permanent Block?</label>
                            <select name="is_permanent" class="form-control">
                                <option value="1">Yes (Permanent)</option>
                                <option value="0">No (Temporary)</option>
                            </select>

                            <label class="mt-3">End Date (if temporary)</label>
                            <input type="date" name="end_date" class="form-control">
                            <input type="hidden" name="active_tab" value="campaignBlock">
                            <input type="hidden" name="report_id" value="{{ request('report_id') }}">

                            <button class="btn btn-danger mt-4">Block Campaign</button>
                        </form>
                    </div>

                    <!-- COMMENT BLOCK TAB -->
                    <div class="tab-pane fade" id="commentBlock">
                        <h4>Block a Comment</h4>

                        <form action="{{ route('admin.block.comment') }}" method="POST">
                            @csrf
                            <label>Comment ID</label>
                            <input type="number" name="comment_id" class="form-control"
                                value="{{  $prefillCommentId ?? ''}}" required>

                            <label class="mt-3">Reason</label>
                            <textarea name="reason" class="form-control" required></textarea>

                            <label class="mt-3">Permanent Block?</label>
                            <select name="is_permanent" class="form-control">
                                <option value="1">Yes (Permanent)</option>
                                <option value="0">No (Temporary)</option>
                            </select>

                            <label class="mt-3">End Date (if temporary)</label>
                            <input type="date" name="end_date" class="form-control">
                            <input type="hidden" name="active_tab" value="commentBlock">
                            <input type="hidden" name="report_id" value="{{ request('report_id') }}">

                            <button class="btn btn-danger mt-4">Block Comment</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection