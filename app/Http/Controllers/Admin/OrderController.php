<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    private function ensureAdmin(): void
    {
        if (!auth()->check() || !(bool) auth()->user()->is_admin) {
            abort(403, 'غير مصرح لك بإدارة الطلبات.');
        }
    }

    /**
     * الطلبات الخاصة بالمستخدمين غير الأدمن فقط.
     */
    private function ordersFromNonAdmins()
    {
        return Order::whereHas('user', function ($q) {
            $q->where(function ($q2) {
                $q2->whereNull('is_admin')->orWhere('is_admin', 0);
            });
        });
    }

    /**
     * حماية: لا نسمح بفتح/تعديل/حذف طلب يخص حساب أدمن.
     */
    private function ensureOrderBelongsToNonAdmin(Order $order): void
    {
        $order->loadMissing('user');

        if ($order->user && (bool) $order->user->is_admin) {
            abort(404, 'الطلب غير موجود.');
        }
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();

        $query = $this->ordersFromNonAdmins()->with('user')->latest();

        if ($request->filled('status') && in_array($request->input('status'), ['pending', 'paid', 'failed', 'cancelled', 'refunded'], true)) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$search}%")
                                                     ->orWhere('name', 'like', "%{$search}%"));
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        $stats = [
            'total_orders'   => $this->ordersFromNonAdmins()->count(),
            'paid_orders'    => $this->ordersFromNonAdmins()->where('status', 'paid')->count(),
            'pending_orders' => $this->ordersFromNonAdmins()->where('status', 'pending')->count(),
            'total_revenue'  => (float) $this->ordersFromNonAdmins()->where('status', 'paid')->sum('total'),
            'today_revenue'  => (float) $this->ordersFromNonAdmins()->where('status', 'paid')->whereDate('paid_at', today())->sum('total'),
            'month_revenue'  => (float) $this->ordersFromNonAdmins()->where('status', 'paid')
                                     ->whereMonth('paid_at', now()->month)
                                     ->whereYear('paid_at', now()->year)
                                     ->sum('total'),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    public function show(Order $order)
    {
        $this->ensureAdmin();
        $this->ensureOrderBelongsToNonAdmin($order);

        $order->load('user', 'items.product', 'payments', 'entitlements');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->ensureAdmin();
        $this->ensureOrderBelongsToNonAdmin($order);

        $allowed = ['pending', 'paid', 'failed', 'cancelled', 'refunded'];

        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', $allowed)],
        ]);

        $order->status = $validated['status'];

        if ($order->status === 'paid' && !$order->paid_at) {
            $order->paid_at = now();
        }

        $order->save();

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح.');
    }

    public function destroy(Order $order)
    {
        $this->ensureAdmin();
        $this->ensureOrderBelongsToNonAdmin($order);

        $order->delete(); // SoftDelete (deleted_at)

        return redirect()->route('admin.orders.index')->with('success', 'تم حذف الطلب بنجاح.');
    }
}