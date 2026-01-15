<div id="viewMode" style="{{ $errors->any() ? 'display:none;' : '' }}">
    <h3>Personal Info</h3>
    <p><strong>Username:</strong> {{ $user->username }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Nationality:</strong> {{ $user->nationality }}</p>
    <p><strong>Bio:</strong> {{ $user->bio ?? 'Tell others what is important for you' }}</p>
    <p><strong>Date of registration:</strong> {{ $user->registration_date->format('d/m/Y') }}</p>
    
    {{-- Botão que ativa o modo de edição --}}
    {{-- @if(!Auth::user()->admin()->exists()) --}}
    @if(Auth::id() === $user->id)
        <button type="button" id="editProfileBtn" class="button">
            Edit Profile
        </button>
    @endif
</div>
<div id="editMode" style="{{ $errors->any() ? '' : 'display:none;' }}">
    <h3>Edit Profile</h3>
    <form id="profileForm" action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PATCH')
        <p><strong>Username:</strong> <input type="text" id="username" name="username" value="{{ $user->username }}" placeholder="Username"></p>
        @error('username')
            <p class="text-danger">{{ $message }}</p>
        @enderror
        
        <p><strong>Email:</strong> <input type="email" id="email" name="email" value="{{ $user->email }}" placeholder="Email"></p>
        @error('email')
            <p class="text-danger">{{ $message }}</p>
        @enderror

        <p><strong>Bio:</strong><input type="text" id="bio" name="bio" value="{{ $user->bio }}" placeholder="Bio">
        @error('bio')
            <p class="text-danger">{{ $message }}</p>
        @enderror

        <p><strong>Nationality:</strong><input type="text" id="nationality" name="nationality" value="{{ $user->nationality }}" placeholder="Nationality">
        @error('nationality')
            <p class="text-danger">{{ $message }}</p>
        @enderror
        
        <p><strong>New Password:</strong> <input type="password" name="password" placeholder="New password"></p>
        <p><strong>Confirm Password:</strong> <input type="password" name="password_confirmation" placeholder="Confirm new password"></p>
        @error('password')
            <p class="text-danger">{{ $message }}</p>
        @enderror

        {{-- Botões de Ação --}}
        <div class="button-group">
            <button type="submit" class="btn save-button">Save</button>
            <button type="button" class="btn cancel-button" id="cancelEditBtn">Cancel</button>
        </div>
    </form>
    <form method="POST" action="{{ route('users.destroy', $user) }}">
        @csrf
        @method('DELETE') <button type="submit" class="btn delete-button mt-3">Delete Account</button>
    </form>
</div>