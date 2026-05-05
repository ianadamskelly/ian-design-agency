<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::query()
            ->with(['category', 'author', 'tags'])
            ->published()
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->whereHas('category', fn ($categoryQuery) => $categoryQuery->where('slug', $request->string('category')));
            })
            ->latest('published_at')
            ->get();

        return view('blog.index', [
            'posts' => $posts,
            'categories' => BlogCategory::query()->published()->orderBy('sort_order')->get(),
        ]);
    }

    public function show(Post $post)
    {
        abort_unless($post->status === 'published' && ($post->published_at === null || $post->published_at->isPast()), 404);

        $post->load(['category', 'author', 'tags']);

        $relatedPosts = Post::query()
            ->with('category')
            ->published()
            ->whereKeyNot($post->getKey())
            ->when($post->blog_category_id, fn ($query) => $query->where('blog_category_id', $post->blog_category_id))
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('blog.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }
}
