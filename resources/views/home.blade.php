@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="page-head">
        <h1>Laravel packages for Bangladesh</h1>
        <p>Try the Sanvalabs packages live. Every result on these pages is produced by the packages themselves.</p>
    </div>

    <div class="grid-2">
        <section class="card">
            <span class="pill">sanvalabs/bangla-converter</span>
            <h2>Bangla Converter</h2>
            <p class="lead">Numbers to Bangla digits and words, dates with Bangla month and day names.</p>

            <dl class="kv" style="margin-bottom: 20px">
                <dt>Today</dt>
                <dd class="bn">{{ BanglaDate::format(now(), 'l, j F Y') }}</dd>
                <dt>{{ number_format(150000) }}</dt>
                <dd class="bn">{{ BanglaNumber::toWords(150000) }}</dd>
                <dt>2026</dt>
                <dd class="bn">{{ BanglaNumber::convert(2026) }}</dd>
            </dl>

            <p class="terminal push-bottom" style="margin-bottom: 16px">composer require sanvalabs/bangla-converter</p>
            <a href="{{ route('bangla') }}" class="btn btn-block">Open Bangla Converter →</a>
        </section>

        <section class="card">
            <span class="pill">sanvalabs/bd-phone-validator</span>
            <h2>BD Phone Validator</h2>
            <p class="lead">Validate Bangladeshi mobile numbers, detect the operator and normalize the format.</p>

            <dl class="kv" style="margin-bottom: 20px">
                <dt>+880 1712-345678</dt>
                <dd><span class="badge">{{ BdPhone::operator('+880 1712-345678') }}</span></dd>
                <dt>Normalized</dt>
                <dd class="mono">{{ BdPhone::normalize('+880 1712-345678') }}</dd>
                <dt>01212345678</dt>
                <dd>{{ BdPhone::isValid('01212345678') ? 'Valid' : 'Invalid' }}</dd>
            </dl>

            <p class="terminal push-bottom" style="margin-bottom: 16px">composer require sanvalabs/bd-phone-validator</p>
            <a href="{{ route('phone.show') }}" class="btn btn-block">Open Phone Validator →</a>
        </section>

        <section class="card">
            <span class="pill">sanvalabs/eloquent-slug</span>
            <h2>Eloquent Slug</h2>
            <p class="lead">Unique slugs for Eloquent models, made automatically when a model is saved.</p>

            <dl class="kv" style="margin-bottom: 20px">
                <dt>Hello World</dt>
                <dd class="mono">hello-world</dd>
                <dt>Again</dt>
                <dd class="mono">hello-world-2</dd>
                <dt class="bn">আমার সোনার বাংলা</dt>
                <dd class="mono">{{ Str::slug('আমার সোনার বাংলা') }}</dd>
            </dl>

            <p class="terminal push-bottom" style="margin-bottom: 16px">composer require sanvalabs/eloquent-slug</p>
            <a href="{{ route('posts.index') }}" class="btn btn-block">Open Eloquent Slug →</a>
        </section>

        <section class="card">
            <span class="pill">sanvalabs/api-response</span>
            <h2>API Response</h2>
            <p class="lead">One JSON shape for every API answer: success, pagination, validation errors and exceptions.
            </p>

            <pre class="code" style="margin-bottom: 20px">{
  <span class="k">"success"</span>: true,
  <span class="k">"message"</span>: "Posts loaded",
  <span class="k">"data"</span>: [ ... ],
  <span class="k">"meta"</span>: { "total": 12 }
}</pre>

            <p class="terminal push-bottom" style="margin-bottom: 16px">composer require sanvalabs/api-response</p>
            <a href="{{ route('api-demo') }}" class="btn btn-block">Open API Response →</a>
        </section>

        <section class="card">
            <span class="pill">sanvalabs/bd-locations</span>
            <h2>BD Locations</h2>
            <p class="lead">Every division, district and upazila of Bangladesh, with Bangla names, Eloquent models and
                dropdown routes.</p>

            <dl class="kv" style="margin-bottom: 20px">
                <dt>Divisions</dt>
                <dd>{{ \Sanvalabs\BdLocations\Models\Division::count() }}</dd>
                <dt>Districts</dt>
                <dd>{{ \Sanvalabs\BdLocations\Models\District::count() }}</dd>
                <dt>Upazilas</dt>
                <dd>{{ \Sanvalabs\BdLocations\Models\Upazila::count() }}</dd>
            </dl>

            <p class="terminal push-bottom" style="margin-bottom: 16px">composer require sanvalabs/bd-locations</p>
            <a href="{{ route('locations.index') }}" class="btn btn-block">Open BD Locations →</a>
        </section>

        <section class="card">
            <span class="pill">sanvalabs/eloquent-image</span>
            <h2>Eloquent Image</h2>
            <p class="lead">One-line image uploads for models: resized, converted to WebP, location data removed, old
                files deleted.</p>

            <pre class="code" style="margin-bottom: 20px">class Photo extends Model
{
    <span class="k">use HasImage;</span>
}

$photo->uploadImage($file);
$photo->image_url;</pre>

            <p class="terminal push-bottom" style="margin-bottom: 16px">composer require sanvalabs/eloquent-image</p>
            <a href="{{ route('photos.index') }}" class="btn btn-block">Open Eloquent Image →</a>
        </section>
    </div>
@endsection
