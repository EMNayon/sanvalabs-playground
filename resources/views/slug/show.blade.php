@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="page-head">
        <a href="{{ route('posts.index') }}" class="hint">← All posts</a>
        <h1 class="bn" style="margin-top: 8px">{{ $post->title }}</h1>
        <p>Found with <code>Post::findBySlug('{{ $post->slug }}')</code></p>
    </div>

    @if (session('updated'))
        @if (session('updated') === $post->slug)
            <div class="alert alert-success">✓ Title updated. The slug stayed the same, so old links still work.</div>
        @else
            <div class="alert alert-success">✓ Title updated. The slug changed from <span class="mono bn">{{ session('updated') }}</span> to <span class="mono bn">{{ $post->slug }}</span>.</div>
        @endif
    @endif

    <div class="grid-2">
        <section class="card">
            <h2>Post</h2>
            <dl class="kv" style="margin-top: 12px">
                <dt>ID</dt>
                <dd class="mono">{{ $post->id }}</dd>
                <dt>Title</dt>
                <dd class="bn">{{ $post->title }}</dd>
                <dt>Slug</dt>
                <dd><span class="badge mono bn">{{ $post->slug }}</span></dd>
                <dt>URL</dt>
                <dd class="mono bn">/slug/{{ $post->slug }}</dd>
                <dt>Updated</dt>
                <dd>{{ $post->updated_at->diffForHumans() }}</dd>
            </dl>
        </section>

        <form method="POST" action="{{ route('posts.update', $post->slug) }}" class="card">
            @csrf
            @method('PUT')

            <h2>Change the title</h2>
            <p class="lead">See what happens to the slug.</p>

            <div class="field">
                <label for="title">New title</label>
                <input type="text" id="title" name="title" value="{{ $post->title }}" autocomplete="off"
                       @class(['input', 'bn', 'invalid' => $errors->has('title')])>
                @error('title')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <span class="legend">When the title changes</span>
                <div class="options">
                    <label class="option"><input type="radio" name="regenerate_on_update" value="0" checked><span>Keep the slug</span></label>
                    <label class="option"><input type="radio" name="regenerate_on_update" value="1"><span>Regenerate the slug</span></label>
                </div>
                <p class="hint" style="margin: 8px 0 0">Config key: <code>regenerate_on_update</code> (default <code>false</code>)</p>
            </div>

            <button type="submit" class="btn btn-block">Update title</button>
        </form>
    </div>
@endsection
