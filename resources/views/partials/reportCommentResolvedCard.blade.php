@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush


<div class="report-resolved-details"> 
    <p><strong>Reason:</strong> {{$commentreport->reason}}</p>
    <p><strong>Reporting date:</strong> {{$commentreport->report_date}}</p>
    <p><strong>Admin response:</strong> {{$commentreport->admin_response}}</p>
    <p><strong>Reported comment: </strong>{{$commentreport->comment->text}}</p>
    <p><strong>Resolved date:</strong> {{$commentreport->resolved_date}}</p>
</div>