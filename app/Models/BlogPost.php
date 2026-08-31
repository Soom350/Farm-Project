<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    protected $fillable = [
        'post_id',
        'slug',
        'title',
        'excerpt',
        'content',
        'category',
        'author',
        'published_at',
        'read_minutes',
        'views',
        'comments',
        'image',
        'image_alt',
        'video_url',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'read_minutes' => 'integer',
            'views' => 'integer',
            'comments' => 'integer',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->orderByDesc('published_at')->orderByDesc('id');
    }

    public static function makePostId(): string
    {
        return 'post-'.bin2hex(random_bytes(4));
    }

    public static function makeSlug(string $title): string
    {
        return Str::slug($title) ?: 'article';
    }
}
