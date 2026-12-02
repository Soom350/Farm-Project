@extends('layouts.admin')
@section('content')
<p>{{ $order->user?->full_name }} · {{ $order->user?->email }}</p>
<p>{{ $order->shipping_line1 }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }} {{ $order->shipping_country }}</p>
<form method="post" action="{{ route('admin.orders.status', order_url_token($order->order_ref)) }}" class="form-inline">
    @csrf
    <select class="form-control" name="status">
        @foreach(\App\Models\Order::STATUSES as $st)
            <option value="{{ $st }}" @selected($order->status===$st)>{{ order_status_label($st) }}</option>
        @endforeach
    </select>
    <button class="btn btn--primary" type="submit">{{ __('admin.common.save') }}</button>
</form>
<ul>
    @foreach($order->items as $item)
        <li>{{ $item->sku }} — {{ $item->name }} × {{ $item->qty }} — {{ money((float)$item->line_total, $order->currency) }}</li>
    @endforeach
</ul>
<p><strong>{{ money((float)$order->total, $order->currency) }}</strong></p>
<div class="actions">
    @foreach(['receipt','invoice','packing_list'] as $type)
        <form method="post" action="{{ route('admin.orders.documents', [order_url_token($order->order_ref), $type]) }}">
            @csrf
            <button class="btn btn--secondary" type="submit">{{ __('admin.docs.type.'.$type) }}</button>
        </form>
        <a class="btn btn--secondary" href="{{ route('admin.documents.download', [order_url_token($order->order_ref), $type]) }}">PDF</a>
    @endforeach
</div>
@endsection
