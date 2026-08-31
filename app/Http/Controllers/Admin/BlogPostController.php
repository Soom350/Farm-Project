<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function index(): View
    {
        return view('admin.blog.index', [
            'posts' => BlogPost::query()->orderByDesc('id')->get(),
            'adminPageTitle' => __('admin.blog.title'),
            'nav' => 'blog',
        ]);
    }

    public function create(MediaService $media): View
    {
        return view('admin.blog.edit', [
            'post' => new BlogPost(['status' => 'draft', 'author' => 'Admin', 'read_minutes' => 1]),
            'images' => $media->listImages(),
            'adminPageTitle' => __('admin.blog.new'),
            'nav' => 'blog',
        ]);
    }

    public function edit(string $postId, MediaService $media): View
    {
        $post = BlogPost::query()->where('post_id', $postId)->firstOrFail();

        return view('admin.blog.edit', [
            'post' => $post,
            'images' => $media->listImages(),
            'adminPageTitle' => $post->title,
            'nav' => 'blog',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['post_id'] = BlogPost::makePostId();
        if (($data['slug'] ?? '') === '') {
            $data['slug'] = BlogPost::makeSlug($data['title']);
        }
        BlogPost::query()->create($data);

        return redirect()->route('admin.blog')->with('info', __('admin.common.save'));
    }

    public function update(Request $request, string $postId): RedirectResponse
    {
        $post = BlogPost::query()->where('post_id', $postId)->firstOrFail();
        $data = $this->validated($request, $post->id);
        if (($data['slug'] ?? '') === '') {
            $data['slug'] = BlogPost::makeSlug($data['title']);
        }
        $post->update($data);

        return redirect()->route('admin.blog')->with('info', __('admin.common.save'));
    }

    public function destroy(string $postId): RedirectResponse
    {
        BlogPost::query()->where('post_id', $postId)->delete();

        return redirect()->route('admin.blog')->with('info', __('admin.common.delete'));
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('blog_posts', 'slug')->ignore($ignoreId)],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'category' => ['nullable', 'string', 'max:64'],
            'author' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
            'read_minutes' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'string', 'max:512'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'video_url' => ['nullable', 'string', 'max:512'],
            'status' => ['required', 'in:draft,published,archived'],
        ]);
    }
}
