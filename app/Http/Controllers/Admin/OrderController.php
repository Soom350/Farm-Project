<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\DocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $q = (string) $request->query('q', '');
        $orders = Order::query()->with('user')
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $term = '%'.$q.'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('order_ref', 'like', $term)
                        ->orWhereHas('user', function ($u) use ($term) {
                            $u->where(function ($userQuery) use ($term) {
                                $userQuery->where('email', 'like', $term)
                                    ->orWhere('full_name', 'like', $term);
                            });
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'status' => $status,
            'q' => $q,
            'adminPageTitle' => __('admin.orders.title'),
            'nav' => 'orders',
        ]);
    }

    public function show(string $orderRef): View
    {
        $order = Order::query()->where('order_ref', $orderRef)->with(['items', 'user', 'documents'])->firstOrFail();

        return view('admin.orders.show', [
            'order' => $order,
            'adminPageTitle' => $order->order_ref,
            'nav' => 'orders',
        ]);
    }

    public function updateStatus(Request $request, string $orderRef): RedirectResponse
    {
        $order = Order::query()->where('order_ref', $orderRef)->firstOrFail();
        $status = (string) $request->input('status');
        $allowed = ['processing', 'pending_payment', 'paid', 'shipped', 'delivered', 'cancelled'];
        if (in_array($status, $allowed, true)) {
            $order->update(['status' => $status]);
        }

        return back()->with('info', __('admin.common.save'));
    }

    public function generateDocument(string $orderRef, string $type, DocumentService $documents): RedirectResponse
    {
        $order = Order::query()->where('order_ref', $orderRef)->firstOrFail();
        abort_unless(isset($documents->types()[$type]), 404);
        $documents->generate($order, $type);

        return back()->with('info', __('admin.common.save'));
    }

    public function downloadDocument(Request $request, string $orderRef, string $type, DocumentService $documents): StreamedResponse
    {
        $order = Order::query()->where('order_ref', $orderRef)->with('documents')->firstOrFail();
        abort_unless($request->user()?->isAdmin() || $order->user_id === $request->user()?->id, 403);
        abort_unless(isset($documents->types()[$type]), 404);

        $doc = $order->documents->firstWhere('document_type', $type);
        if (! $doc) {
            $doc = $documents->generate($order, $type);
        }

        abort_unless(Storage::disk('local')->exists($doc->file_path), 404);

        return Storage::disk('local')->download($doc->file_path, basename($doc->file_path));
    }
}
