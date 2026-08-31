@extends('layouts.admin')
@section('content')
<div class="actions">
    <a class="btn btn--primary" href="{{ route('admin.products.create') }}">{{ __('admin.products.new') }}</a>
    <a class="btn btn--secondary" href="{{ route('admin.media') }}">{{ __('admin.media.title') }}</a>
</div>
<form method="get" class="admin-toolbar">
    <input class="form-control" name="q" value="{{ $filters['q'] }}" placeholder="{{ __('admin.products.search_placeholder') }}">
    <select class="form-control" name="status">
        <option value="">{{ __('admin.products.catalog_status') }}</option>
        <option value="active" @selected($filters['status']==='active')>{{ __('catalog.status.active') }}</option>
        <option value="inactive" @selected($filters['status']==='inactive')>{{ __('catalog.status.inactive') }}</option>
    </select>
    <button class="btn btn--primary" type="submit">{{ __('admin.common.filter') }}</button>
</form>
<div class="admin-table-wrap">
<table class="admin-table">
    <thead><tr><th>SKU</th><th>{{ __('admin.common.title') }}</th><th>{{ __('site.products.price') }}</th><th>{{ __('admin.common.status') }}</th><th></th></tr></thead>
    <tbody>
        @foreach($products as $product)
            <tr>
                <td>{{ $product->sku }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ money((float)$product->price, $product->currency) }}</td>
                <td>{{ $product->status }} / {{ availability_label($product->availability) }}</td>
                <td>
                    <a class="btn btn--secondary btn--sm" href="{{ route('admin.products.edit', $product->product_id) }}">{{ __('admin.common.edit') }}</a>
                    <form method="post" action="{{ route('admin.products.destroy', $product->product_id) }}" onsubmit="return confirm(@json(__('admin.common.confirm_delete')))">
                        @csrf @method('DELETE')
                        <button class="btn btn--secondary btn--sm" type="submit">{{ __('admin.common.delete') }}</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection
