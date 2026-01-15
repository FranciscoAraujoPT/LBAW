<h1>Congratulations!</h1>
<p>Your campaign <strong>{{ $campaign->title }}</strong> has reached its goal.</p>

<p>
    View Campaign: {{ url('/campaigns/' . $campaign->id) }}
</p>