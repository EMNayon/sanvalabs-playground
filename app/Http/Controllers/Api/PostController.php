<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Sanvalabs\ApiResponse\Concerns\ApiResponse;

class PostController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(Post::latest('id')->paginate(3, ['id', 'title', 'slug']), 'Posts loaded');
    }

    public function show(int $id)
    {
        // findOrFail throws a ModelNotFoundException; the package turns it into a 404.
        return $this->success(Post::findOrFail($id, ['id', 'title', 'slug']));
    }

    public function store(Request $request)
    {
        // A failed validation becomes a 422 in the same format.
        $request->validate(['title' => ['required', 'string', 'min:3', 'max:200']]);

        return $this->created(Post::create(['title' => $request->title])->only('id', 'title', 'slug'), 'Post created');
    }

    public function search(Request $request)
    {
        $post = Post::where('title', 'like', '%'.$request->query('q').'%')->first(['id', 'title', 'slug']);

        return $post ? $this->success($post) : $this->notFound('No post matches "'.$request->query('q').'".');
    }
}
