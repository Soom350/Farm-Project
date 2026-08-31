<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $category = (string) $request->query('category', '');
        $posts = BlogPost::query()->published()
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->get();

        return view('blog.index', [
            'posts' => $posts,
            'category' => $category,
            'categories' => [
                '' => __('site.blog.cat.all'),
                'news' => __('site.blog.cat.news'),
                'recipes' => __('site.blog.cat.recipes'),
                'events' => __('site.blog.cat.events'),
            ],
            'pageSlug' => 'blog',
        ]);
    }

    public function show(string $slug): View
    {
        $post = BlogPost::query()->published()->where('slug', $slug)->firstOrFail();
        $post->increment('views');

        return view('blog.show', [
            'post' => $post,
            'pageSlug' => 'blog-post',
        ]);
    }
}
