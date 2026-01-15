@extends('layouts.app')


@push('styles')
<link rel="stylesheet" href="{{ asset('css/campaign/create_campaign.css') }}">
@endpush

@section('content')
    <main class="page-content">

        <h1 class="mb-4 fw-bold text-center">Create a New Campaign</h1>

        @if(session('error'))
            <p class="alert alert-danger">{{ session('error') }}</p>
        @endif
        
        @if($errors->any())
            <fieldset class="alert alert-danger">
                <ul class = "mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </fieldset>
        @endif

        <form action="{{ route('campaigns.store') }}" method="POST" enctype="multipart/form-data" id="create-campaign-form">
            @csrf

            <fieldset>
                <label for="title">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required>
                @error('title') <p class="text-danger">{{ $message }}</p> @enderror
            </fieldset>

            <fieldset>
                <label for="short">
                    Small Description
                    <span class="help-icon" title="The text that displays on the campaign card.">ⓘ</span>
                </label>
                <textarea id="short" name="small_description" required>{{ old('small_description') }}</textarea>
                @error('small_description') <p class="text-danger">{{ $message }}</p> @enderror
            </fieldset>

            <fieldset>
                <label for="long">
                    Full Description
                    <span class="help-icon" title="The text that displays on the campaign page.">ⓘ</span>
                </label>
                <textarea id="long" name="long_description" required>{{ old('long_description') }}</textarea>
                @error('long_description') <p class="text-danger">{{ $message }}</p> @enderror
            </fieldset>

            <fieldset>
                <label for="expiry">
                    Expiry Date
                    <span class="help-icon" title="After the campaign reaches this deadline, it can no longer receive donations and doesn't display on the main page, neither the search.">ⓘ</span>
                </label>
                <input id="expiry" type="date" name="expiry_date" value="{{ old('expiry_date') }}" required  min="{{ date('Y-m-d') }}">
                @error('expiry_date') <p class="text-danger">{{ $message }}</p> @enderror
            </fieldset>

            <fieldset>
                <label for="goal">Goal (€)</label>
                <input id="goal" type="number" name="goal" min="1" value="{{ old('goal') }}" required>
                @error('goal') <p class="text-danger">{{ $message }}</p> @enderror
            </fieldset>

            <fieldset>
                <legend>
                    Select Categories
                    <span class="help-icon" title="After creating the campaign the categories can't be changed. At least one is required.">ⓘ</span>
                </legend>
                <div class="category-checkboxes">
                    @foreach ($categories as $cat)
                        <label>
                            <input type="checkbox" name="categories[]" value="{{ $cat->id }}"
                                {{ (collect(old('categories'))->contains($cat->id)) ? 'checked' : '' }}>
                            {{ $cat->name }}
                        </label>
                    @endforeach
                    @error('categories') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
            </fieldset>

            @include('partials.campaigns.multi_media_upload')

            <button type="submit">Create Campaign</button>
        </form>

    </main>
@endsection

<script src="{{ asset('js/create_campaign_media_preview.js') }}"></script>