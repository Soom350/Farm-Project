@extends('layouts.admin')
@section('content')
<form method="get" class="admin-toolbar">
    <input class="form-control" name="q" value="{{ $q }}">
    <select class="form-control" name="status">
        <option value="">{{ __('admin.status.all') }}</option>
        @foreach(['processing','pending_payment','paid','shipped','delivered','cancelled'] as $st)
            <option value="{{ $st }}" @selected($status===$st)>{{ order_status_label($st) }}</option>
        @endforeach
    </select>
    <button class="btn btn--primary" type="submit">{{ __('admin.common.filter') }}</button>
</form>
<div class="admin-table-wrap">
<table class="admin-table">
    <thead><tr><th>{{ __('admin.dashboard.reference') }}</th><th>{{ __('admin.dashboard.client') }}</th><th>{{ __('admin.dashboard.status') }}</th><th>{{ __('admin.dashboard.total') }}</th></tr></thead>
    <tbody>
        @foreach($orders as $order)
            <tr>
                <td><a href="{{ route('admin.orders.show', $order->order_ref) }}">{{ $order->order_ref }}</a></td>
                <td>{{ $order->user?->full_name }}</td>
                <td>{{ order_status_label($order->status) }}</td>
                <td>{{ money((float)$order->total, $order->currency) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
{{ $orders->links() }}
@endsection
