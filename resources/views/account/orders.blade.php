@extends('layouts.app')
@section('content')
<section class="services">
    <header class="services__header"><h1 class="services__title">{{ __('site.account.orders') }}</h1></header>
    @include('partials.account-nav')
    <article class="service-card"><div class="service-card__body">
        <form method="get" class="form admin-toolbar">
            <div class="field"><label>{{ __('admin.dashboard.reference') }}</label><input class="form-control" name="q" value="{{ $q }}" placeholder="TF-"></div>
            <div class="field"><label>{{ __('admin.dashboard.status') }}</label>
                <select class="form-control" name="status">
                    <option value="">{{ __('admin.status.all') }}</option>
                    @foreach(['processing','pending_payment','paid','shipped','delivered','cancelled'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ order_status_label($st) }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn--primary" type="submit">{{ __('admin.common.filter') }}</button>
        </form>
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('admin.dashboard.reference') }}</th>
                    <th>{{ __('admin.dashboard.status') }}</th>
                    <th>{{ __('admin.dashboard.total') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><a href="{{ route('account.order', order_url_token($order->order_ref)) }}">{{ $order->order_ref }}</a></td>
                        <td><span class="status-pill">{{ order_status_label($order->status) }}</span></td>
                        <td>{{ money((float)$order->total, $order->currency) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="empty-state">{{ __('admin.dashboard.no_orders') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $orders->links() }}
    </div></article>
</section>
@endsection
