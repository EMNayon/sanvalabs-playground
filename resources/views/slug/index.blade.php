@extends('layouts.app')

@section('title', 'Eloquent Slug')

@section('content')
    <div class="page-head">
        <span class="pill">sanvalabs/eloquent-slug</span>
        <h1>Eloquent Slug</h1>
        <p>Create a post and the <code>HasSlug</code> trait gives it a unique slug before it is saved. Try the same title twice, or a Bangla title.</p>
    </div>

    <div class="grid-2">
        <form method="POST" action="{{ route('posts.store') }}" class="card">
            @csrf

            <div class="field">
                <label for="title">Post title</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Hello World"
                       autocomplete="off" autofocus @class(['input', 'invalid' => $errors->has('title')])>
                @error('title')
                    <p class="error-text">{{ $message }}</p>
                @enderror
                <div class="chips">
                    @foreach (['Hello World', 'Laravel 13 is here!', 'আমার সোনার বাংলা', 'ঢাকা শহর'] as $sample)
                        <button type="button" class="chip bn" data-target="title" data-fill="{{ $sample }}">{{ $sample }}</button>
                    @endforeach
                </div>
            </div>

            <div class="field">
                <label for="slug">Custom slug <span class="hint">· optional, leave empty to generate</span></label>
                <input type="text" id="slug" name="slug" placeholder="my-own-slug" autocomplete="off" class="input mono">
            </div>

            <div class="field">
                <span class="legend">Separator</span>
                <div class="options">
                    <label class="option"><input type="radio" name="separator" value="-" @checked(old('separator', '-') === '-')><span class="mono">hello-world</span></label>
                    <label class="option"><input type="radio" name="separator" value="_" @checked(old('separator') === '_')><span class="mono">hello_world</span></label>
                </div>
            </div>

            <div class="field">
                <span class="legend">Bangla titles</span>
                <div class="options">
                    <label class="option"><input type="radio" name="keep_unicode" value="0" @checked(! old('keep_unicode'))><span>Transliterate <span class="mono hint">amar-sonar-bangla</span></span></label>
                    <label class="option"><input type="radio" name="keep_unicode" value="1" @checked(old('keep_unicode'))><span>Keep Bangla <span class="bn hint">আমার-সোনার-বাংলা</span></span></label>
                </div>
            </div>

            <button type="submit" class="btn btn-block">Create post</button>
        </form>

        <section class="card">
            <h2>How it works</h2>
            <p class="lead">All of this comes from one line in the model.</p>
            <pre class="code"><span class="c">// app/Models/Post.php</span>
class Post extends Model
{
    <span class="k">use HasSlug;</span>
}

Post::create(['title' => 'Hello World']);
<span class="c">// slug: hello-world</span>

Post::create(['title' => 'Hello World']);
<span class="c">// slug: hello-world-2</span>

Post::findBySlug('hello-world');</pre>

            <dl class="kv" style="margin-top: 20px">
                <dt>Posts</dt>
                <dd>{{ $posts->count() }}</dd>
                <dt>Unique slugs</dt>
                <dd>{{ $posts->pluck('slug')->unique()->count() }} <span class="hint">· always equal to posts</span></dd>
            </dl>
        </section>
    </div>

    <section class="card">
        <div class="card-head">
            <div>
                <h2>Posts</h2>
                <p class="lead" style="margin: 0">Newest first. Click a slug to open the post with <code>findBySlug()</code>.</p>
            </div>
            @if ($posts->isNotEmpty())
                <form method="POST" action="{{ route('posts.destroy-all') }}" onsubmit="return confirm('Delete all posts?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-ghost">Clear all</button>
                </form>
            @endif
        </div>

        @if ($posts->isEmpty())
            <p class="empty">No posts yet. Create one above.</p>
        @else
            <div class="table-wrap">
                <table>
                    <tr><th>#</th><th>Title</th><th>Slug</th></tr>
                    @foreach ($posts as $post)
                        <tr @class(['highlight' => session('created') === $post->id])>
                            <td class="mono hint">{{ $post->id }}</td>
                            <td class="bn">{{ $post->title }}</td>
                            <td><a href="{{ route('posts.show', $post->slug) }}" class="mono bn">{{ $post->slug }}</a></td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @endif
    </section>
@endsection
