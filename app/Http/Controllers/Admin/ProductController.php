<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CatalogService;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request, CatalogService $catalog): View
    {
        $filters = [
            'q' => (string) $request->query('q', ''),
            'availability' => (string) $request->query('availability', ''),
            'status' => (string) $request->query('status', ''),
        ];

        $products = Product::query()
            ->when($filters['q'] !== '', function ($q) use ($filters) {
                $term = '%'.$filters['q'].'%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('name', 'like', $term)
                        ->orWhere('sku', 'like', $term)
                        ->orWhere('short_description', 'like', $term);
                });
            })
            ->when($filters['availability'] !== '', fn ($q) => $q->where('availability', $filters['availability']))
            ->when($filters['status'] !== '', fn ($q) => $q->where('status', $filters['status']))
            ->orderBy('id')
            ->get();

        return view('admin.products.index', [
            'products' => $products,
            'filters' => $filters,
            'categories' => $catalog->categories(),
            'adminPageTitle' => __('admin.products.title'),
            'nav' => 'products',
        ]);
    }

    public function create(CatalogService $catalog, MediaService $media): View
    {
        return view('admin.products.edit', [
            'product' => new Product(['status' => 'active', 'availability' => 'in_stock', 'currency' => 'USD', 'shipping_eligible' => true]),
            'categories' => $catalog->categories(),
            'images' => $media->listImages(),
            'adminPageTitle' => __('admin.products.new'),
            'nav' => 'products',
        ]);
    }

    public function edit(string $productId, CatalogService $catalog, MediaService $media): View
    {
        $product = Product::query()->where('product_id', $productId)->firstOrFail();

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => $catalog->categories(),
            'images' => $media->listImages(),
            'adminPageTitle' => $product->name,
            'nav' => 'products',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['product_id'] = Product::makeProductId();
        $data['sku'] = strtoupper($data['sku']);
        Product::query()->create($data);

        return redirect()->route('admin.products')->with('info', __('admin.common.save'));
    }

    public function update(Request $request, string $productId): RedirectResponse
    {
        $product = Product::query()->where('product_id', $productId)->firstOrFail();
        $data = $this->validated($request, $product->id);
        $data['sku'] = strtoupper($data['sku']);
        $product->update($data);

        return redirect()->route('admin.products')->with('info', __('admin.common.save'));
    }

    public function destroy(string $productId): RedirectResponse
    {
        Product::query()->where('product_id', $productId)->delete();

        return redirect()->route('admin.products')->with('info', __('admin.common.delete'));
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:64', Rule::unique('products', 'sku')->ignore($ignoreId)],
            'name' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:8'],
            'unit' => ['nullable', 'string', 'max:32'],
            'availability' => ['required', 'in:in_stock,out_of_stock,backorder,preorder,discontinued'],
            'stock_qty' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'image' => ['nullable', 'string', 'max:512'],
            'weight_kg' => ['nullable', 'numeric', 'min:0'],
            'shipping_eligible' => ['sometimes', 'boolean'],
            'category_slugs' => ['nullable'],
            'tags' => ['nullable'],
        ]);

        $cats = $data['category_slugs'] ?? [];
        if (is_string($cats)) {
            $cats = array_values(array_filter(array_map('trim', explode(',', $cats))));
        }
        $tags = $data['tags'] ?? [];
        if (is_string($tags)) {
            $tags = array_values(array_filter(array_map('trim', explode(',', $tags))));
        }

        $data['category_slugs'] = $cats;
        $data['tags'] = $tags;
        $data['shipping_eligible'] = $request->boolean('shipping_eligible');
        $data['specs_json'] = [];
        $data['compliance_json'] = ['certifications' => ['Quality Control']];

        return $data;
    }
}
