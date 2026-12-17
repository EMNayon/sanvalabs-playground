<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;

/**
 * Eloquent Slug demo. Posts are looked up with the package's findBySlug()
 * instead of route model binding, to show that method.
 */
class PostController extends Controller
{
    public function index()
    {
        return view('slug.index', ['posts' => Post::latest('id')->get()]);
    }

    public function store(StorePostRequest $request)
    {
        config($request->slugConfig());

        // The HasSlug trait fills in the slug while saving.
        $post = Post::create($request->safe()->only('title', 'slug'));

        return back()
            ->withInput($request->safe()->except('title', 'slug'))
            ->with('created', $post->id);
    }

    public function show(string $slug)
    {
        return view('slug.show', ['post' => $this->findOrFail($slug)]);
    }

    public function update(UpdatePostRequest $request, string $slug)
    {
        $post = $this->findOrFail($slug);

        config($request->slugConfig());
        $post->update($request->safe()->only('title'));

        return redirect()->route('posts.show', $post->slug)->with('updated', $slug);
    }

    public function destroyAll()
    {
        Post::query()->delete();

        return back();
    }

    protected function findOrFail(string $slug): Post
    {
        return Post::findBySlug($slug) ?? abort(404);
    }
}
