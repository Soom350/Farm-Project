<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CheckoutService;
use App\Services\SupabaseAuthClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $orders = $user->orders()->orderByDesc('id')->limit(5)->get();

        return view('account.index', [
            'user' => $user,
            'orders' => $orders,
            'stats' => [
                'orders_count' => $user->orders()->count(),
                'total_spent' => $user->orders()->selectRaw('currency, SUM(total) AS amount')->groupBy('currency')->pluck('amount', 'currency'),
                'last_order' => $orders->first(),
            ],
            'pageSlug' => 'account',
        ]);
    }

    public function profile(Request $request): View
    {
        return view('account.profile', [
            'user' => $request->user(),
            'pageSlug' => 'account-profile',
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'company_name' => ['nullable', 'string', 'max:255'],
        ]);
        $request->user()->update($data);
        $request->user()->syncSupabaseAccount();

        return back()->with('info', __('admin.common.save'));
    }

    public function updatePassword(Request $request, SupabaseAuthClient $supabase): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $result = $supabase->signIn((string) $request->user()->email, (string) $request->input('current_password'));
        if (empty($result['ok']) || empty($result['access_token']) || ! $supabase->updatePasswordWithAccessToken($result['access_token'], (string) $request->input('password'))) {
            return back()->withErrors(['current_password' => trans('auth.password')]);
        }
        $request->session()->put('supabase_access_token', $result['access_token']);
        $request->session()->regenerate();

        return back()->with('info', __('site.auth.mail.password_changed_flash'));
    }

    public function addresses(Request $request, CheckoutService $checkout): View
    {
        return view('account.addresses', [
            'user' => $request->user(),
            'countries' => $checkout->countries(),
            'pageSlug' => 'account-addresses',
        ]);
    }

    public function updateAddresses(Request $request): RedirectResponse
    {
        $request->user()->update([
            'default_shipping_country' => strtoupper((string) $request->input('shipping_country')),
            'default_shipping_line1' => $request->input('shipping_line1'),
            'default_shipping_line2' => $request->input('shipping_line2') ?: null,
            'default_shipping_city' => $request->input('shipping_city'),
            'default_shipping_region' => $request->input('shipping_region') ?: null,
            'default_shipping_postal_code' => $request->input('shipping_postal_code'),
            'default_billing_country' => strtoupper((string) $request->input('billing_country')),
            'default_billing_line1' => $request->input('billing_line1'),
            'default_billing_line2' => $request->input('billing_line2') ?: null,
            'default_billing_city' => $request->input('billing_city'),
            'default_billing_region' => $request->input('billing_region') ?: null,
            'default_billing_postal_code' => $request->input('billing_postal_code'),
        ]);

        $request->user()->syncSupabaseAccount();

        return back()->with('info', __('admin.common.save'));
    }

    public function orders(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $q = (string) $request->query('q', '');
        $orders = $request->user()->orders()
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($q !== '', fn ($query) => $query->where('order_ref', 'like', '%'.$q.'%'))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('account.orders', [
            'orders' => $orders,
            'status' => $status,
            'q' => $q,
            'pageSlug' => 'account-orders',
        ]);
    }

    public function order(Request $request, string $orderRef): View
    {
        $order = Order::query()
            ->where('order_ref', $orderRef)
            ->where('user_id', $request->user()->id)
            ->with(['items', 'documents'])
            ->firstOrFail();

        return view('account.order', [
            'order' => $order,
            'pageSlug' => 'order',
        ]);
    }

    public function status(Request $request): View
    {
        $orderRef = trim((string) $request->input('order', ''));
        $order = null;
        if ($orderRef !== '') {
            $order = Order::query()
                ->where('order_ref', $orderRef)
                ->where('user_id', $request->user()->id)
                ->first();
        }

        return view('account.status', [
            'order' => $order,
            'orderRef' => $orderRef,
            'pageSlug' => 'order-status',
        ]);
    }
}
