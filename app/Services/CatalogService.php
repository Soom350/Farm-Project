<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CatalogService
{
    public function categories(): array
    {
        return config('catalog.categories', []);
    }

    public function categoryBySlug(string $slug): ?array
    {
        foreach ($this->categories() as $category) {
            if (($category['slug'] ?? '') === $slug) {
                return $category;
            }
        }

        return null;
    }

    public function search(array $query, bool $includeInactive = false): Collection
    {
        $q = trim((string) ($query['q'] ?? ''));
        $category = trim((string) ($query['category'] ?? ''));
        $availability = trim((string) ($query['availability'] ?? ''));
        $minPrice = isset($query['min_price']) && $query['min_price'] !== '' ? (float) $query['min_price'] : null;
        $maxPrice = isset($query['max_price']) && $query['max_price'] !== '' ? (float) $query['max_price'] : null;
        $sort = trim((string) ($query['sort'] ?? 'relevance'));
        $tag = trim((string) ($query['tag'] ?? ''));

        $items = Product::query()
            ->when(! $includeInactive, fn ($builder) => $builder->active())
            ->orderBy('id')
            ->get();

        $items = $items->filter(function (Product $p) use ($q, $category, $availability, $minPrice, $maxPrice, $tag) {
            $cats = $p->category_slugs ?? [];
            $tags = $p->tags ?? [];
            if ($category !== '' && ! in_array($category, $cats, true)) {
                return false;
            }
            if ($availability !== '' && $p->availability !== $availability) {
                return false;
            }
            if ($tag !== '' && ! in_array($tag, $tags, true)) {
                return false;
            }
            if ($minPrice !== null && $p->price < $minPrice) {
                return false;
            }
            if ($maxPrice !== null && $p->price > $maxPrice) {
                return false;
            }
            if ($q === '') {
                return true;
            }
            $hay = mb_strtolower($p->name.' '.$p->short_description.' '.$p->sku);

            return str_contains($hay, mb_strtolower($q));
        })->values();

        return $items->sort(function (Product $a, Product $b) use ($sort, $q) {
            if ($sort === 'price_asc') {
                return $a->price <=> $b->price;
            }
            if ($sort === 'price_desc') {
                return $b->price <=> $a->price;
            }
            if ($sort === 'new') {
                return strcmp($b->product_id, $a->product_id);
            }
            if ($sort === 'availability') {
                return strcmp($a->availability, $b->availability);
            }
            if ($q !== '') {
                $needle = mb_strtolower($q);
                $aScore = 0;
                $bScore = 0;
                if (mb_strtolower($a->sku) === $needle) {
                    $aScore += 100;
                }
                if (mb_strtolower($b->sku) === $needle) {
                    $bScore += 100;
                }
                if (str_contains(mb_strtolower($a->name), $needle)) {
                    $aScore += 50;
                }
                if (str_contains(mb_strtolower($b->name), $needle)) {
                    $bScore += 50;
                }
                if ($aScore !== $bScore) {
                    return $bScore <=> $aScore;
                }
            }

            return strcmp($a->name, $b->name);
        })->values();
    }
}
