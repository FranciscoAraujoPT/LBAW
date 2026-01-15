<fieldset>
    <label>Upload Media</label>

    <div class="custom-file-wrapper">
        <input type="file" id="media-input" name="media[]" multiple accept="image/*,video/*" class="form-control">
        <label for="media-input" class="custom-file-btn">Choose Files</label>
    </div>

    @error('temp_media')
        <p class="text-danger">{{ $message }}</p>
    @enderror

    @error('temp_media.*')
        <p class="text-danger">{{ $message }}</p>
    @enderror

    <div id="temp-media-inputs"></div>

    <small class="text-muted">You can select multiple files. Previews will appear below.</small>

    <section id="media-preview">
        @foreach ($tempMedia as $media)
            <section class="preview-item">
                @if (Str::endsWith($media->path, ['.mp4','.mov','.avi']))
                    <video class="preview-video" width="100" height="100" controls>
                        <source src="{{ Str::startsWith($media->path, ['http://', 'https://']) ? $media->path : asset('storage/' . $media->path) }}" type="video/mp4" alt="Campaign added media">
                    </video>
                @else
                    <img width="100" height="100" src="{{ Str::startsWith($media->path, ['http://', 'https://']) ? $media->path : asset('storage/' . $media->path) }}" class="preview-image" alt="Campaign added media">
                @endif

                <input type="hidden" name="temp_media[]" value="{{ $media->id }}">

                <button type="button" class="preview-remove-btn">X</button>
            </section>
        @endforeach
    </section>

</fieldset>