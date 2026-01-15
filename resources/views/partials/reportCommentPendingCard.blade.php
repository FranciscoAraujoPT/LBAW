@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

<div class="report-pending-details">

    {{-- VIEW MODE --}}
    <div class="report-view">
        <p><strong>Reason:</strong> {{ $commentreport->reason }}</p>
        <p><strong>Reporting date:</strong> {{ $commentreport->report_date }}</p>

        <p><strong>Reported comment:</strong></p>
        <blockquote>
            {{ $commentreport->comment->text }}
        </blockquote>

        <div class="report-actions">
            {{-- ACCEPT → BLOCK COMMENT --}}
            <a href="{{ route('admin.block.panel', [
    'comment_id' => $commentreport->id_comment,
    'report_id' => $commentreport->id
]) }}#commentBlock" class="btn accept-btn">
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
        <form method="POST" action="{{ route('admin.reports.comment.resolve', $commentreport->id) }}">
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