@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

<div class="report-pending-details">

    {{-- VIEW MODE --}}
    <div class="report-view">
        <p><strong>Reason:</strong> {{ $campaignreport->reason }}</p>
        <p><strong>Reporting date:</strong> {{ $campaignreport->report_date }}</p>

        <p>
            <strong>Check Campaign:</strong>
            <a href="{{ route('campaigns.show', $campaignreport->id_campaign) }}">
                Campaign
            </a>
        </p>

        <div class="report-actions">
            {{-- ACCEPT --}}
            <a href="{{ route('admin.block.panel', [
    'campaign_id' => $campaignreport->id_campaign,
    'report_id' => $campaignreport->id
]) }}#campaignBlock" class="btn accept-btn">
                Accept
            </a>

            {{-- REJECT --}}
            <button type="button" class="btn reject-btn">
                Reject
            </button>
        </div>
    </div>

    {{-- REJECT FORM (HIDDEN) --}}
    <div class="report-reject-form" style="display:none;">
        <form method="POST" action="{{ route('admin.reports.campaign.resolve', $campaignreport->id) }}">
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