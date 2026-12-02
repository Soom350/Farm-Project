@extends('layouts.admin')
@section('content')
<div class="admin-stats">
    <article class="admin-stat-card">
        <p class="admin-stat-card__label">{{ __('admin.dashboard.orders') }}</p>
        <p class="admin-stat-card__value">{{ $ordersCount }}</p>
    </article>
    <article class="admin-stat-card">
        <p class="admin-stat-card__label">{{ __('admin.dashboard.pending') }}</p>
        <p class="admin-stat-card__value">{{ $pendingCount }}</p>
    </article>
    <article class="admin-stat-card">
        <p class="admin-stat-card__label">{{ __('admin.dashboard.revenue') }}</p>
        <p class="admin-stat-card__value">@forelse($revenue as $currency => $amount)<span>{{ money((float) $amount, $currency) }}</span> @empty {{ money(0) }} @endforelse</p>
    </article>
    <article class="admin-stat-card">
        <p class="admin-stat-card__label">{{ __('admin.dashboard.products') }}</p>
        <p class="admin-stat-card__value">{{ $productsCount }}</p>
    </article>
    <article class="admin-stat-card">
        <p class="admin-stat-card__label">{{ __('admin.dashboard.blog_posts') }}</p>
        <p class="admin-stat-card__value">{{ $postsCount }}</p>
    </article>
</div>
<div class="actions">
    <a class="btn btn--primary" href="{{ route('admin.products') }}">{{ __('admin.dashboard.manage_products') }}</a>
    <a class="btn btn--secondary" href="{{ route('admin.blog') }}">{{ __('admin.dashboard.manage_blog') }}</a>
    <a class="btn btn--secondary" href="{{ route('admin.orders') }}">{{ __('admin.dashboard.manage_orders') }}</a>
</div>
<section class="admin-panel">
    <div class="admin-panel__header">
        <h2 class="admin-panel__title">{{ __('admin.dashboard.recent_orders') }}</h2>
    </div>
    @if($recentOrders->isEmpty())
        <p class="empty-state">{{ __('admin.dashboard.no_orders') }}</p>
    @else
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>{{ __('admin.dashboard.reference') }}</th>
                        <th>{{ __('admin.dashboard.client') }}</th>
                        <th>{{ __('admin.dashboard.status') }}</th>
                        <th>{{ __('admin.dashboard.total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', order_url_token($order->order_ref)) }}">{{ $order->order_ref }}</a></td>
                            <td>{{ $order->user?->full_name }}</td>
                            <td><span class="status-pill">{{ order_status_label($order->status) }}</span></td>
                            <td>{{ money((float)$order->total, $order->currency) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
