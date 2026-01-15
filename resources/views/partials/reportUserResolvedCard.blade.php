@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

<div class="report-resolved-details"> 
    <p><strong>Reason:</strong> {{$userreport->reason}}</p>
    <p><strong>Reporting date:</strong> {{$userreport->report_date}}</p>
    <p><strong>Admin response:</strong> {{$userreport->admin_response}}</p>
    <p><strong>Resolved date:</strong> {{$userreport->resolved_date}}</p>
    <p><strong>Check Profile: </strong><a href="{{ route('users.show', $userreport->id_reported) }}">Profile</a></li></p>
</div>