@extends('layouts.app')

@section('title', 'Eloquent Image')

@use('Illuminate\Support\Number')

@php
    $latest = session('uploaded') ? $photos->firstWhere('id', session('uploaded')) : null;
    $withImage = $photos->filter->hasImage()->count();
@endphp

@section('content')
    <div class="page-head">
        <span class="pill">sanvalabs/eloquent-image</span>
        <h1>Eloquent Image</h1>
        <p>Upload a photo and the <code>HasImage</code> trait turns it upright, removes location data, scales it down, converts it and deletes old files. Try a large photo from your phone.</p>
    </div>

    <div class="grid-2">
        <form method="POST" action="{{ route('photos.store') }}" enctype="multipart/form-data" class="card">
            @csrf
            <h2>Upload</h2>
            <p class="lead"><code>$photo->uploadImage($request->file('photo'))</code></p>

            <div class="field">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="{{ old('title', 'My photo') }}" autocomplete="off"
                       @class(['input', 'invalid' => $errors->has('title')])>
                @error('title') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="photo">Photo <span class="hint">· JPG, PNG, WebP or GIF, up to 20 MB</span></label>
                <input type="file" id="photo" name="photo" accept="image/*" data-preview="preview"
                       @class(['input', 'file-input', 'invalid' => $errors->has('photo')])>
                @error('photo') <p class="error-text">{{ $message }}</p> @enderror
                <div id="preview" class="preview" hidden>
                    <img alt="Selected photo">
                    <span class="hint mono"></span>
                </div>
            </div>

            @include('partials.image-options')

            <button type="submit" class="btn btn-block">Upload</button>
        </form>

        <section class="card">
            <h2>Before and after</h2>

            @if ($latest?->stored_size)
                <p class="lead">{{ session('replaced') ? 'Replaced the image of' : 'Uploaded' }} <strong>{{ $latest->title }}</strong></p>

                <img src="{{ $latest->image_url }}" alt="{{ $latest->title }}" class="result-image">

                <div class="table-wrap">
                    <table class="compare">
                        <tr><th></th><th>Uploaded</th><th>Stored</th></tr>
                        <tr>
                            <td>Size</td>
                            <td>{{ Number::fileSize($latest->original_size, 1) }}</td>
                            <td><strong>{{ Number::fileSize($latest->stored_size, 1) }}</strong></td>
                        </tr>
                        <tr>
                            <td>Dimensions</td>
                            <td>{{ $latest->original_width }} × {{ $latest->original_height }}</td>
                            <td>{{ $latest->stored_width }} × {{ $latest->stored_height }}</td>
                        </tr>
                        <tr>
                            <td>Type</td>
                            <td class="mono">{{ $latest->original_type }}</td>
                            <td class="mono">{{ $latest->stored_type }}</td>
                        </tr>
                    </table>
                </div>

                @php($saved = $latest->original_size ? 1 - $latest->stored_size / $latest->original_size : 0)
                <div @class(['alert', 'alert-success' => $saved > 0, 'alert-error' => $saved <= 0]) style="margin: 16px 0 0">
                    @if ($saved > 0)
                        ✓ {{ round($saved * 100) }}% smaller
                    @else
                        The stored file is {{ round(-$saved * 100) }}% larger. Small, already compressed files can grow; try WebP or a lower quality.
                    @endif
                </div>

                @if (session('replaced'))
                    <p class="hint" style="margin: 12px 0 0">The old file <span class="mono">{{ session('replaced') }}</span> was deleted.</p>
                @endif
            @else
                <p class="lead">Upload a photo to compare the file you sent with the file the package stored.</p>
                <img src="{{ config('eloquent-image.placeholder') }}" alt="" class="result-image">
            @endif
        </section>
    </div>

    <section class="card">
        <div class="card-head">
            <div>
                <h2>Photos</h2>
                <p class="lead" style="margin: 0">Replace an image and the old file goes. Delete a photo and its file goes too.</p>
            </div>
            <div @class(['disk-check', 'ok' => $files === $withImage])>
                <strong>{{ $withImage }}</strong> photos with an image ·
                <strong>{{ $files }}</strong> files on disk ({{ Number::fileSize($filesSize, 1) }})
                <span class="hint">{{ $files === $withImage ? '✓ no leftover files' : '✗ files and photos do not match' }}</span>
            </div>
        </div>

        @if ($photos->isEmpty())
            <p class="empty">No photos yet.</p>
        @else
            <div class="gallery">
                @foreach ($photos as $photo)
                    <article @class(['photo', 'highlight' => session('uploaded') === $photo->id])>
                        <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" loading="lazy">
                        <div class="photo-body">
                            <strong>{{ $photo->title }}</strong>
                            <span class="hint mono">
                                @if ($photo->hasImage())
                                    {{ Number::fileSize($photo->stored_size ?? 0, 1) }} · {{ $photo->stored_width }}×{{ $photo->stored_height }} · {{ Str::after($photo->stored_type, '/') }}
                                @else
                                    No image: <code>image_url</code> gives the placeholder
                                @endif
                            </span>

                            <div class="photo-actions">
                                <form method="POST" action="{{ route('photos.update', $photo) }}" enctype="multipart/form-data">
                                    @csrf
                                    <label class="btn btn-ghost btn-sm">
                                        {{ $photo->hasImage() ? 'Replace' : 'Add image' }}
                                        <input type="file" name="photo" accept="image/*" hidden onchange="this.form.submit()">
                                    </label>
                                </form>
                                @if ($photo->hasImage())
                                    <form method="POST" action="{{ route('photos.destroy-image', $photo) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-ghost btn-sm">Remove image</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('photos.destroy', $photo) }}" onsubmit="return confirm('Delete this photo and its file?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-ghost btn-sm danger">Delete</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <style>
        .file-input { padding: 9px 12px; font-size: .92rem; cursor: pointer; }
        .file-input::file-selector-button { font: inherit; font-weight: 600; margin-right: 12px; padding: 6px 12px; border: 0; border-radius: 8px; background: var(--accent-soft); color: var(--accent); cursor: pointer; }
        .preview { display: flex; align-items: center; gap: 12px; margin-top: 10px; }
        .preview[hidden] { display: none; }
        .preview img { width: 64px; height: 64px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); }
        .result-image { display: block; width: 100%; max-height: 280px; object-fit: contain; background: var(--surface-2); border-radius: 10px; margin: 0 0 16px; }
        .compare td:first-child { color: var(--muted); }
        .btn-sm { padding: 6px 12px; font-size: .85rem; }
        .btn.danger { color: var(--error); }
        .btn.danger:hover { background: var(--error-soft); color: var(--error); }

        .disk-check { font-size: .88rem; padding: 8px 12px; border-radius: 10px; background: var(--error-soft); color: var(--error); text-align: right; }
        .disk-check.ok { background: var(--success-soft); color: var(--success); }
        .disk-check .hint { display: block; color: inherit; opacity: .85; }

        .gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; }
        .photo { border: 1px solid var(--border); border-radius: 12px; overflow: hidden; background: var(--surface); }
        .photo.highlight { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-soft); }
        .photo img { display: block; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; background: var(--surface-2); }
        .photo-body { padding: 12px; display: flex; flex-direction: column; gap: 4px; }
        .photo-actions { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
        .photo-actions form { margin: 0; }
        @media (max-width: 720px) { .disk-check { text-align: left; } .card-head { flex-direction: column; } }
    </style>

    <script>
        // Show the chosen file and its size before uploading.
        document.querySelectorAll('[data-preview]').forEach((input) => {
            input.addEventListener('change', () => {
                const box = document.getElementById(input.dataset.preview);
                const file = input.files[0];
                box.hidden = ! file;
                if (! file) return;
                box.querySelector('img').src = URL.createObjectURL(file);
                box.querySelector('span').textContent = `${file.name} · ${(file.size / 1024 / 1024).toFixed(2)} MB`;
            });
        });
    </script>
@endsection
