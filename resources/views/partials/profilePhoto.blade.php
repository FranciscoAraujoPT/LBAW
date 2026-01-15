@php use Illuminate\Support\Str; @endphp

<div class="photo-wrapper">
    <div class="profile-photo">
        <img src="{{ $user->profile_picture
    ? (Str::startsWith($user->profile_picture, ['http://', 'https://'])
        ? $user->profile_picture
        : asset('storage/' . $user->profile_picture))
    : asset('images/default_profile.png')
            }}" alt="Profile Photo">
    </div>
    {{-- @if(!Auth::user()->admin()->exists()) --}}
    @if(Auth::id() === $user->id)
        <form id="photoUploadForm" method="POST" action="{{ route('users.updatePhoto', $user) }}"
            enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <input type="file" name="profile_picture" id="profilePictureInput" accept="image/*">
            <button type="submit" class="submit-photo-btn">Upload Foto</button>
        </form>
    @endif
</div>