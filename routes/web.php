<?php

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use Sanvalabs\BanglaConverter\Facades\BanglaNumber;
use Sanvalabs\BdLocations\Models\Division;
use Sanvalabs\BdLocations\Models\Upazila;
use Sanvalabs\BdPhone\Facades\BdPhone;
use Sanvalabs\BdPhone\Rules\ValidBdPhone;

Route::view('/', 'home');

Route::view('/api-demo', 'api');

Route::get('/locations', function (Request $request) {
    $search = trim((string) $request->query('q'));

    return view('locations', [
        'divisions' => Division::withCount(['districts', 'upazilas'])->orderBy('name')->get(),
        'search' => $search,
        'results' => $search === '' ? collect() : Upazila::with('district.division')
            ->where(fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('name_bn', 'like', "%{$search}%"))
            ->orderBy('name')
            ->limit(25)
            ->get(),
    ]);
});

// Full details of one upazila for the dropdown result card.
Route::get('/locations/upazilas/{upazila}', function (int $upazila) {
    $upazila = Upazila::with('district.division')->findOrFail($upazila);

    return response()->json([
        'upazila' => $upazila->only('name', 'name_bn', 'bbs_code', 'lat', 'lon'),
        'district' => $upazila->district->only('name', 'name_bn', 'bbs_code'),
        'division' => $upazila->district->division->only('name', 'name_bn', 'bbs_code'),
    ]);
})->whereNumber('upazila');

Route::get('/bangla', function (Request $request) {
    $number = trim((string) $request->query('number', '1250000'));
    $english = BanglaNumber::toEnglish($number);

    try {
        $words = BanglaNumber::toWords($english);
    } catch (InvalidArgumentException) {
        $words = null;
    }

    try {
        $date = Carbon::parse($request->query('date', now()->format('Y-m-d\TH:i')));
    } catch (Exception) {
        $date = now();
    }

    return view('bangla', [
        'number' => $number,
        'digits' => BanglaNumber::convert($english),
        'english' => $english,
        'words' => $words,
        'date' => $date,
        'format' => (string) $request->query('format', 'l, j F Y, h:i A'),
        'formats' => ['j F Y', 'l, j F Y', 'D, j M Y', 'd/m/Y', 'h:i A', 'j F Y, h:i A'],
    ]);
});

Route::get('/phone', function () {
    return view('phone', [
        'operators' => array_unique(config('bd-phone.operators')),
    ]);
});

Route::post('/phone', function (Request $request) {
    $lang = $request->input('lang') === 'bn' ? 'bn' : 'en';
    app()->setLocale($lang);

    // Only accept operator names that exist in the config.
    $allowed = array_values(array_intersect(
        (array) $request->input('operators', []),
        config('bd-phone.operators'),
    ));

    $request->validate(
        ['phone' => ['required', new ValidBdPhone($allowed)]],
        [],
        ['phone' => $lang === 'bn' ? 'মোবাইল নম্বর' : 'mobile number'],
    );

    return back()->withInput()->with('result', [
        'input' => $request->phone,
        'normalized' => BdPhone::normalize($request->phone),
        'operator' => BdPhone::operator($request->phone),
        'international' => BdPhone::international($request->phone),
    ]);
});

// Slug options from the form apply only to that one request.
$slugOptions = function (Request $request): void {
    config([
        'eloquent-slug.separator' => $request->input('separator') === '_' ? '_' : '-',
        'eloquent-slug.keep_unicode' => $request->boolean('keep_unicode'),
        'eloquent-slug.regenerate_on_update' => $request->boolean('regenerate_on_update'),
    ]);
};

Route::get('/slug', function () {
    return view('slug.index', ['posts' => Post::latest('id')->get()]);
});

Route::post('/slug', function (Request $request) use ($slugOptions) {
    $request->validate(['title' => ['required', 'string', 'max:200'], 'slug' => ['nullable', 'string', 'max:200']]);
    $slugOptions($request);

    $post = Post::create($request->only('title', 'slug'));

    return back()->withInput($request->except('title', 'slug'))->with('created', $post->id);
});

Route::delete('/slug', function () {
    Post::query()->delete();

    return back();
});

Route::get('/slug/{slug}', function (string $slug) {
    $post = Post::findBySlug($slug) ?? abort(404);

    return view('slug.show', ['post' => $post]);
});

Route::put('/slug/{slug}', function (Request $request, string $slug) use ($slugOptions) {
    $request->validate(['title' => ['required', 'string', 'max:200']]);
    $post = Post::findBySlug($slug) ?? abort(404);

    $slugOptions($request);
    $post->update(['title' => $request->title]);

    return redirect('/slug/'.rawurlencode($post->slug))->with('updated', $slug);
});
