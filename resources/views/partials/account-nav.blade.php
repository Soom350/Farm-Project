@php($user = $user ?? auth()->user())
<nav class="account-tabs" aria-label="{{ __('site.account.title') }}">
    <a class="btn {{ request()->routeIs('account') ? 'btn--primary' : 'btn--secondary' }}" href="{{ route('account') }}">{{ __('site.account.overview') }}</a>
    <a class="btn {{ request()->routeIs('account.profile') ? 'btn--primary' : 'btn--secondary' }}" href="{{ route('account.profile') }}">{{ __('site.account.profile') }}</a>
    <a class="btn {{ request()->routeIs('account.addresses') ? 'btn--primary' : 'btn--secondary' }}" href="{{ route('account.addresses') }}">{{ __('site.account.addresses') }}</a>
    <a class="btn {{ request()->routeIs('account.orders') || request()->routeIs('account.order') ? 'btn--primary' : 'btn--secondary' }}" href="{{ route('account.orders') }}">{{ __('site.account.orders') }}</a>
    <a class="btn {{ request()->routeIs('order.status') ? 'btn--primary' : 'btn--secondary' }}" href="{{ route('order.status') }}">{{ __('site.status.title') }}</a>
</nav>
