@extends('layouts.admin')
@section('content')
<form method="post" action="{{ $product->exists ? route('admin.products.update', $product->product_id) : route('admin.products.store') }}" class="form">
    @csrf
    @if($product->exists) @method('PUT') @endif
    <div class="grid grid--2">
        <div class="field"><label>SKU</label><input class="form-control" name="sku" value="{{ old('sku', $product->sku) }}" required></div>
        <div class="field"><label>{{ __('admin.common.title') }}</label><input class="form-control" name="name" value="{{ old('name', $product->name) }}" required></div>
        <div class="field"><label>{{ __('site.products.price') }}</label><input class="form-control" name="price" type="number" step="0.01" value="{{ old('price', $product->price) }}" required></div>
        <div class="field"><label>Currency</label><input class="form-control" name="currency" value="{{ old('currency', $product->currency ?: 'USD') }}"></div>
        <div class="field"><label>Unit</label><input class="form-control" name="unit" value="{{ old('unit', $product->unit) }}"></div>
        <div class="field"><label>Stock</label><input class="form-control" name="stock_qty" type="number" value="{{ old('stock_qty', $product->stock_qty ?? 0) }}"></div>
        <div class="field">
            <label>{{ __('site.products.availability') }}</label>
            <select class="form-control" name="availability">
                @foreach(['in_stock','out_of_stock','backorder','preorder','discontinued'] as $k)
                    <option value="{{ $k }}" @selected(old('availability', $product->availability)===$k)>{{ __('catalog.avail.'.$k) }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label>{{ __('admin.common.status') }}</label>
            <select class="form-control" name="status">
                <option value="active" @selected(old('status', $product->status)==='active')>{{ __('catalog.status.active') }}</option>
                <option value="inactive" @selected(old('status', $product->status)==='inactive')>{{ __('catalog.status.inactive') }}</option>
            </select>
        </div>
        <div class="field"><label>Image</label><input class="form-control" name="image" value="{{ old('image', $product->image) }}" placeholder="logo_slide_img/..."></div>
        <div class="field"><label>Weight kg</label><input class="form-control" name="weight_kg" type="number" step="0.001" value="{{ old('weight_kg', $product->weight_kg) }}"></div>
    </div>
    <div class="field"><label>Short</label><textarea class="form-control" name="short_description">{{ old('short_description', $product->short_description) }}</textarea></div>
    <div class="field"><label>Description</label><textarea class="form-control" name="description">{{ old('description', $product->description) }}</textarea></div>
    <div class="field"><label>Categories (csv)</label><input class="form-control" name="category_slugs" value="{{ old('category_slugs', implode(',', $product->category_slugs ?? [])) }}"></div>
    <div class="field"><label>Tags (csv)</label><input class="form-control" name="tags" value="{{ old('tags', implode(',', $product->tags ?? [])) }}"></div>
    <label class="footer-checkbox"><input type="checkbox" name="shipping_eligible" value="1" @checked(old('shipping_eligible', $product->shipping_eligible))> Shipping eligible</label>
    <button class="btn btn--primary" type="submit">{{ __('admin.common.save') }}</button>
</form>
@endsection
