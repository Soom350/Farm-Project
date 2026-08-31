<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CatalogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request, CatalogService $catalog): View
    {
        $filters = [
            'q' => (string) $request->query('q', ''),
            'category' => (string) $request->query('category', ''),
            'availability' => (string) $request->query('availability', ''),
            'min_price' => (string) $request->query('min_price', ''),
            'max_price' => (string) $request->query('max_price', ''),
            'sort' => (string) $request->query('sort', 'relevance'),
            'tag' => (string) $request->query('tag', ''),
        ];

        return view('catalog.index', [
            'filters' => $filters,
            'products' => $catalog->search($filters),
            'categories' => $catalog->categories(),
            'pageSlug' => 'products',
        ]);
    }

    public function category(string $slug, CatalogService $catalog): View
    {
        $category = $catalog->categoryBySlug($slug);
        abort_if(! $category, 404);

        $filters = ['category' => $slug, 'sort' => 'relevance'];

        return view('catalog.category', [
            'category' => $category,
            'products' => $catalog->search($filters),
            'pageSlug' => 'category',
        ]);
    }

    public function show(string $sku): View
    {
        $product = Product::query()->where('sku', $sku)->first();
        if (! $product) {
            return view('catalog.missing', ['sku' => $sku, 'pageSlug' => 'product']);
        }

        $cats = $product->category_slugs ?? [];
        $related = Product::query()->active()
            ->where('sku', '!=', $product->sku)
            ->get()
            ->filter(fn (Product $p) => count(array_intersect($p->category_slugs ?? [], $cats)) > 0)
            ->take(4);

        return view('catalog.show', [
            'product' => $product,
            'related' => $related,
            'pageSlug' => 'product',
        ]);
    }
}
