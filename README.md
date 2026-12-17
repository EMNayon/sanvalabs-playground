# Sanvalabs Playground

A Laravel app that shows the Sanvalabs packages for Bangladesh working live: convert numbers and dates to Bangla, validate Bangladeshi mobile numbers, give Eloquent models unique slugs, return every API response in one JSON format, pick any division, district or upazila, and upload images that are resized and cleaned up for you.

| Package | What it does | Links |
|---|---|---|
| [`sanvalabs/bangla-converter`](https://github.com/EMNayon/bangla-converter) | Numbers to Bangla digits and words, dates with Bangla month and day names | [Packagist](https://packagist.org/packages/sanvalabs/bangla-converter) |
| [`sanvalabs/bd-phone-validator`](https://github.com/EMNayon/bd-phone-validator) | Validates BD mobile numbers, detects the operator, normalizes the format | [Packagist](https://packagist.org/packages/sanvalabs/bd-phone-validator) |
| [`sanvalabs/eloquent-slug`](https://github.com/EMNayon/eloquent-slug) | Unique slugs for Eloquent models, with Bangla title support | [Packagist](https://packagist.org/packages/sanvalabs/eloquent-slug) |
| [`sanvalabs/api-response`](https://github.com/EMNayon/api-response) | One JSON format for API success, pagination, validation errors and exceptions | [Packagist](https://packagist.org/packages/sanvalabs/api-response) |
| [`sanvalabs/bd-locations`](https://github.com/EMNayon/bd-locations) | All divisions, districts and upazilas with Bangla names, models and dropdown routes | [Packagist](https://packagist.org/packages/sanvalabs/bd-locations) |
| [`sanvalabs/eloquent-image`](https://github.com/EMNayon/eloquent-image) | One-line image uploads for models: resize, WebP, EXIF removal, old files deleted | [Packagist](https://packagist.org/packages/sanvalabs/eloquent-image) |

## Pages

### Home: `/`
One card per package, with live examples and the install command.

### Bangla Converter: `/bangla`
- **Number:** type any number (English or Bangla digits) and see it as Bangla digits and words.
  `1250000` → `১২৫০০০০` → `বারো লক্ষ পঞ্চাশ হাজার`
- **Date:** pick a date and time, write any [PHP date format](https://www.php.net/manual/en/datetime.format.php), and compare six preset formats side by side.
  `l, j F Y, h:i A` → `মঙ্গলবার, ১০ নভেম্বর ২০২৬, ০৮:০৩ অপরাহ্ণ`
- **Blade helpers:** `bn_number()`, `bn_words()` and `bn_date()` in action.

### Phone Validator: `/phone`
- Validate a number with the `ValidBdPhone` rule. Sample numbers fill the field with one click.
- Allow only some operators (Grameenphone, Banglalink, Teletalk, Airtel, Robi).
- Switch error messages between English and Bangla.
- See the operator, the normalized number and the international format for a valid number.

| Input | Result |
|---|---|
| `+880 1812-345678` | ✓ Robi · `01812345678` · `+8801812345678` |
| `12345` | ✗ The mobile number must be a valid Bangladeshi mobile number. |
| `8801912345678` with only Grameenphone allowed, in Bangla | ✗ মোবাইল নম্বর অবশ্যই Grameenphone নম্বর হতে হবে। |

### Eloquent Slug: `/slug`
- Create posts and watch the `HasSlug` trait give each one a unique slug.
- Choose the separator (`-` or `_`), and whether Bangla titles are transliterated or kept in Bangla.
- Set a custom slug by hand, or leave it empty to generate one.
- Open a post at `/slug/{slug}`, found with `Post::findBySlug()`. Bangla slugs work in the URL too.
- Change a post's title and choose whether the slug stays the same or is regenerated.

| Title | Option | Slug |
|---|---|---|
| `Hello World` | | `hello-world` |
| `Hello World` (again) | | `hello-world-2` |
| `আমার সোনার বাংলা` | Transliterate | `amar-sonar-bangla` |
| `আমার সোনার বাংলা` | Keep Bangla | `আমার-সোনার-বাংলা` |
| `Laravel 13 is here!` | Custom slug `My Own Slug`, separator `_` | `my_own_slug` |

### API Response: `/api-demo`
- Send requests to the app's real API endpoints and see the status code and JSON response.
- Successes come from `$this->success()`, `$this->created()` and the `response()->success()` macro.
- Errors thrown by Laravel itself are formatted by the package, with no extra code in the routes.

| Request | Status | Response |
|---|---|---|
| `GET /api/posts?page=1` | 200 | Posts in `data`, page details in `meta` |
| `POST /api/posts` | 201 | The new post with its slug |
| `POST /api/posts` with an empty title | 422 | `message` plus every error under `errors` |
| `GET /api/posts/99999` | 404 | `Resource not found.` (from `findOrFail()`) |
| `GET /api/me` | 401 | `Unauthenticated.` |
| `GET /api/admin` | 403 | `Admins only.` |
| `GET /api/crash` | 500 | Real message only while `APP_DEBUG=true`, otherwise `Server Error` |

### BD Locations: `/locations`
- **Dependent dropdown:** choose a division, then a district, then an upazila. The lists come from the package's JSON routes, and the page shows each API call it makes.
- Switch the dropdowns between English and Bangla names without losing the selection.
- See the full address, BBS codes and a map link for the chosen upazila.
- **Search** upazilas in English or Bangla, with their district and division from the relationships.
- A table of all divisions with their district and upazila counts, from `withCount()` and `hasManyThrough`.

| Division | District | Upazilas |
|---|---|---|
| Dhaka (ঢাকা) | Dhaka (ঢাকা) | Dhamrai, Dohar, Keraniganj, Nawabganj, Savar |

### Eloquent Image: `/image`
- Upload a photo with a title and see the uploaded file next to the stored one: size, dimensions and type.
- Choose the format (WebP, JPG, PNG or the original), the quality (60, 80, 90) and the largest side (800, 1600, 2400 px) for each upload.
- **Replace** an image and the old file is deleted. **Remove image** clears it and `image_url` falls back to a placeholder. **Delete** a photo and its file goes too.
- A counter compares photos with files on disk, to show no file is left behind.

| Uploaded | Stored |
|---|---|
| 5.65 MB, 4000 × 3000 JPG | 152 KB, 1600 × 1200 WebP (97% smaller) |
| 31 KB, 900 × 1200 PNG | 4.6 KB, 900 × 1200 WebP (85% smaller) |

The UI follows the system light or dark theme and works on mobile.

## Requirements

- PHP 8.3 or newer, with the `pdo_sqlite` or `pdo_mysql` extension
- Composer 2
- SQLite (default) or MySQL, for the Eloquent Slug, API Response, BD Locations and Eloquent Image demos
- The GD extension, for the Eloquent Image demo

No Node.js or build step is needed.

## Getting started

```bash
git clone https://github.com/EMNayon/sanvalabs-playground.git
```

```bash
cd sanvalabs-playground
```

```bash
composer install
```

```bash
cp .env.example .env
```

```bash
php artisan key:generate
```

```bash
php artisan migrate
```

When asked, let Laravel create the SQLite database file.

```bash
php artisan bd-locations:seed
```

This loads the 8 divisions, 64 districts and 495 upazilas. The migration for their tables is already in `database/migrations`.

```bash
php artisan storage:link
```

This makes uploaded images reachable under `/storage`.

```bash
composer serve
```

Open http://localhost:8000.

`composer serve` starts PHP's built-in server with uploads of up to 20 MB, so large phone photos work. `php artisan serve` also works, but uses the upload limit from your `php.ini` (often 2 MB).

### Using MySQL instead of SQLite

Set the database in `.env` before running `php artisan migrate`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=playground
DB_USERNAME=your-username
DB_PASSWORD=your-password
```

`php artisan migrate` offers to create the `playground` database if it does not exist.

## How the packages are used

All six packages register themselves through Laravel package auto-discovery, so there is no provider or alias to add.

**Bangla Converter** in a controller ([`BanglaConverterController`](app/Http/Controllers/BanglaConverterController.php)) and Blade ([`bangla.blade.php`](resources/views/bangla.blade.php)):

```blade
{{ BanglaNumber::toWords($number) }}
{{ BanglaDate::format($date, 'l, j F Y') }}
{{ bn_number(1250) }} টাকা
```

**Phone Validator** in a form request ([`CheckPhoneRequest`](app/Http/Requests/CheckPhoneRequest.php)) and controller ([`PhoneController`](app/Http/Controllers/PhoneController.php)):

```php
use Sanvalabs\BdPhone\Rules\ValidBdPhone;

public function rules(): array
{
    return [
        'phone' => ['required', new ValidBdPhone(['Grameenphone', 'Robi'])],
    ];
}
```

```php
use Sanvalabs\BdPhone\Facades\BdPhone;

BdPhone::operator($phone);       // Grameenphone
BdPhone::international($phone);  // +8801712345678
```

**Eloquent Slug** in a model ([`app/Models/Post.php`](app/Models/Post.php)):

```php
use Sanvalabs\EloquentSlug\HasSlug;

class Post extends Model
{
    use HasSlug;

    protected $fillable = ['title', 'slug'];
}

Post::create(['title' => 'Hello World']);   // slug: hello-world
Post::findBySlug('hello-world');
```

The `posts` table needs a unique `slug` column ([migration](database/migrations/2026_12_06_102056_create_posts_table.php)).

**API Response** in an API controller ([`app/Http/Controllers/Api/PostController.php`](app/Http/Controllers/Api/PostController.php)):

```php
use Sanvalabs\ApiResponse\Concerns\ApiResponse;

class PostController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(Post::latest('id')->paginate(3), 'Posts loaded');
    }

    public function show(int $id)
    {
        return $this->success(Post::findOrFail($id));   // 404 in the same format if missing
    }
}
```

API routes live in [`routes/api.php`](routes/api.php), registered with `api:` in [`bootstrap/app.php`](bootstrap/app.php), so every URL there starts with `/api`.

**BD Locations** with its models ([`LocationController`](app/Http/Controllers/LocationController.php)) and dropdown routes ([`config/bd-locations.php`](config/bd-locations.php)):

```php
use Sanvalabs\BdLocations\Models\Division;
use Sanvalabs\BdLocations\Models\Upazila;

Division::withCount(['districts', 'upazilas'])->get();
Upazila::with('district.division')->where('name_bn', 'like', '%সাভার%')->get();
```

```php
// config/bd-locations.php
'routes' => [
    'enabled' => true,   // GET /bd-locations/divisions, /divisions/{id}/districts, /districts/{id}/upazilas
],
```

The tables were created with `php artisan bd-locations:install`, which published the migration, migrated and loaded the data.

**Eloquent Image** in a model ([`Photo`](app/Models/Photo.php)) and controller ([`PhotoController`](app/Http/Controllers/PhotoController.php)):

```php
use Sanvalabs\EloquentImage\HasImage;

class Photo extends Model
{
    use HasImage;
}

$photo->uploadImage($request->file('photo'));
$photo->image_url;      // /storage/photos/....webp, or the placeholder
$photo->deleteImage();
```

The placeholder is set in [`config/eloquent-image.php`](config/eloquent-image.php).

## Project structure

Routes only point to controllers, validation lives in form requests, and models only hold what the packages need.

```
routes/
├── web.php                         Demo pages, one named group per package
└── api.php                         API endpoints under /api
bootstrap/app.php                   Registers routes/api.php
app/Http/Controllers/
├── BanglaConverterController.php   /bangla
├── PhoneController.php             /phone
├── PostController.php              /slug (Eloquent Slug)
├── LocationController.php          /locations
├── PhotoController.php             /image (Eloquent Image)
└── Api/
    ├── PostController.php          /api/posts, with the ApiResponse trait
    └── DemoController.php          /api/ping, /api/me, /api/admin, /api/crash
app/Http/Requests/
├── CheckPhoneRequest.php           ValidBdPhone rule, Bangla or English messages
├── StorePostRequest.php            New post
├── UpdatePostRequest.php           New title
├── StorePhotoRequest.php           New photo
└── UpdatePhotoRequest.php          Replacement image
app/Models/
├── Post.php                        HasSlug trait
└── Photo.php                       HasImage trait
app/Support/ImageInfo.php           Size and dimensions for the before and after table
database/migrations/
├── ..._create_posts_table.php      posts table with title and slug
├── ..._create_bd_locations_tables.php   Published by bd-locations:install
├── ..._create_photos_table.php     photos table with title and image
└── ..._add_stored_info_to_photos_table.php   Stored image details for the demo
resources/views/
├── layouts/app.blade.php           Shared layout: header, footer, styles
├── home.blade.php                  Home page
├── bangla.blade.php                Bangla Converter demo
├── phone.blade.php                 Phone Validator demo
├── api.blade.php                   API Response demo
├── locations.blade.php             BD Locations demo
├── image.blade.php                 Eloquent Image demo
├── partials/image-options.blade.php  Format, quality and size options
└── slug/
    ├── index.blade.php             Create and list posts
    └── show.blade.php              One post, change its title
config/bd-locations.php             Dropdown routes turned on
config/playground.php               Package list for the header menu and footer
config/eloquent-image.php           Placeholder image
public/images/placeholder.svg       Shown when a photo has no image
config/app.php                      Timezone set to Asia/Dhaka
```

## Adding a new package

1. `composer require sanvalabs/{name}`
2. Add a controller, a named route group in `routes/web.php`, and a view that uses `@extends('layouts.app')`. Put validation in a form request
3. Add one entry to [`config/playground.php`](config/playground.php):

```php
[
    'name' => 'eloquent-image',      // repository and Composer name
    'title' => 'Eloquent Image',     // shown in the menu
    'summary' => 'Image uploads for models',
    'path' => 'image',               // demo page URL
],
```

The header's Packages menu and the footer links update by themselves.

4. Add a card for it on the home page ([`resources/views/home.blade.php`](resources/views/home.blade.php)) and a section in this README.

## Notes

- Some demos let the form change a package's config for one request, to compare settings. This is marked "Demo only" in the form requests. A real app sets these once in the package's config file.
- The timezone is `Asia/Dhaka`, so times show in Bangladesh time.
- Sessions and cache use files (`SESSION_DRIVER=file`, `CACHE_STORE=file`). Only the Eloquent Slug, API Response, BD Locations and Eloquent Image demos use the database.

## License

MIT
