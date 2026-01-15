@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

<div class="report-resolved-details"> 
    <p><strong>Reason:</strong> {{$campaignreport->reason}}</p>
    <p><strong>Reporting date:</strong> {{$campaignreport->report_date}}</p>
    <p><strong>Admin response:</strong> {{$campaignreport->admin_response}}</p>
    <p><strong>Resolved date:</strong> {{$campaignreport->resolved_date}}</p>
    <p><strong>Check Campaign: </strong><a href="{{ route('campaigns.show', $campaignreport->id_campaign) }}"> Campaign </a> </p>
</div>