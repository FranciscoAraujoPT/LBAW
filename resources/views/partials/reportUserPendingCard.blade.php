@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

<div class="report-pending-details">

    {{-- VIEW MODE --}}
    <div class="report-view">
        <p><strong>Reason:</strong> {{ $userreport->reason }}</p>
        <p><strong>Reporting date:</strong> {{ $userreport->report_date }}</p>

        <p>
            <strong>Check Profile:</strong>
            <a href="{{ route('users.show', $userreport->id_reported) }}">
                Profile
            </a>
        </p>

        <div class="report-actions">
            {{-- ACCEPT → BLOCK USER --}}
            <a href="{{ route('admin.block.panel', [
    'email' => $userreport->reported->email,
    'report_id' => $userreport->id
]) }}#userBlock" class="btn accept-btn">
                Accept
            </a>

            {{-- REJECT --}}
            <button type="button" class="btn reject-btn">
                Reject
            </button>
        </div>
    </div>

    {{-- REJECT FORM --}}
    <div class="report-reject-form" style="display:none;">
        <form method="POST" action="{{ route('admin.reports.user.resolve', $userreport->id) }}">
            @csrf

            <label>Admin response</label>
            <textarea name="admin_response" class="form-control" required></textarea>

            <div class="mt-3">
                <button class="btn btn-secondary">
                    Resolve Report
                </button>

                <button type="button" class="btn btn-link back-btn">
                    ← Back
                </button>
            </div>
        </form>
    </div>

</div>