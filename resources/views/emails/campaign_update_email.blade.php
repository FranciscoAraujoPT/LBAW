<h2>New Update for {{ $campaign->title }}</h2>

<h3>{{ $update->title }}</h3>

<p>{{ $update->description }}</p>

<p>
    View Campaign: {{ url('/campaigns/' . $campaign->id) }}
</p>
