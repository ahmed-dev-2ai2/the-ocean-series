<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\UserEntitlement;
use App\Services\PaymobService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class OrderController extends Controller
{
    /**
     * 🛒 بدء عملية شراء لمنتج (ينشئ طلباً معلّقاً أو يعيد استخدام طلب قائم)
     */
    public function initiate(Product $product)
    {
        $user = auth()->user();

        if (!$product->is_active || $product->status !== 'published') {
            abort(404, 'هذا المنتج غير متاح للشراء.');
        }

        // المستخدم يملك المنتج بالفعل؟
        if ($user->ownsProduct($product->id)) {
            return $this->redirectAfterPurchase($product, '✅ أنت تملك هذا المنتج بالفعل.');
        }

        // طلب معلّق لنفس المنتج؟
        $existingOrder = Order::where('user_id', $user->id)
            ->where('status', 'pending')
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->latest()
            ->first();

        if ($existingOrder) {
            return redirect()->route('orders.checkout', $existingOrder);
        }

        // إنشاء طلب جديد
        $order = DB::transaction(function () use ($user, $product) {
            $order = Order::create([
                'user_id'      => $user->id,
                'order_number' => Order::generateOrderNumber(),
                'subtotal'     => $product->price,
                'discount'     => 0,
                'total'        => $product->price,
                'currency'     => $product->currency ?? 'EGP',
                'status'       => 'pending',
                'placed_at'    => now(),
            ]);

            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $product->id,
                'product_name' => $product->name,
                'unit_price'   => $product->price,
                'quantity'     => 1,
                'total'        => $product->price,
            ]);

            return $order;
        });

        return redirect()->route('orders.checkout', $order);
    }

    /**
     * 💳 صفحة الدفع (Checkout)
     */
    public function checkout(Order $order, PaymobService $paymob)
    {
        $this->authorizeOrder($order);

        if ($order->status === 'paid') {
            return redirect()->route('orders.success', $order);
        }

        $order->load('items.product');
        $paymobEnabled = $paymob->isConfigured();

        return view('orders.checkout', compact('order', 'paymobEnabled'));
    }

    /**
     * 💳 بدء الدفع عبر بوابة Paymob
     */
    public function payWithPaymob(Request $request, Order $order, PaymobService $paymob)
    {
        $this->authorizeOrder($order);

        if ($order->status === 'paid') {
            return redirect()->route('orders.success', $order);
        }

        if (! $paymob->isConfigured()) {
            return redirect()->route('orders.checkout', $order)
                ->with('error', 'بوابة الدفع Paymob غير مفعّلة حالياً.');
        }

        $method = $request->input('method', 'card') === 'wallet' ? 'wallet' : 'card';
        $merchantOrderId = $order->order_number . '-' . strtoupper(uniqid());

        try {
            $user = auth()->user();

            // 1) Authenticate
            $authToken = $paymob->authenticate();

            // 2) Register order on Paymob
            $paymobOrder = $paymob->registerOrder($authToken, $order, $merchantOrderId);
            $paymobOrderId = (int) $paymobOrder['id'];

            // 3) Request payment key
            $paymentToken = $paymob->requestPaymentKey($authToken, $paymobOrderId, $order, $user, $method);

            // 4) Record pending payment
            Payment::create([
                'order_id'       => $order->id,
                'user_id'        => $user->id,
                'gateway'        => 'paymob',
                'method'         => $method,
                'transaction_id' => (string) $paymobOrderId,
                'reference'      => $merchantOrderId,
                'amount'         => $order->total,
                'currency'       => $order->currency ?? 'EGP',
                'status'         => 'pending',
                'metadata'       => [
                    'paymob_order_id' => $paymobOrderId,
                    'hmac_verified'   => false,
                ],
            ]);

            return redirect()->away($paymob->getIframeUrl($paymentToken));
        } catch (Throwable $e) {
            return redirect()->route('orders.checkout', $order)
                ->with('error', 'حدث خطأ أثناء الاتصال ببوابة الدفع Paymob: ' . $e->getMessage());
        }
    }

    /**
     * 🧪 الدفع التجريبي (محاكاة نجاح الدفع)
     */
    public function testPay(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->status === 'paid') {
            return redirect()->route('orders.success', $order);
        }

        DB::transaction(function () use ($order) {
            $user = auth()->user();

            // 1) تسجيل الدفعة
            Payment::create([
                'order_id'       => $order->id,
                'user_id'        => $user->id,
                'gateway'        => 'test',
                'method'         => 'test',
                'transaction_id' => 'TEST-' . strtoupper(uniqid()),
                'reference'      => $order->order_number,
                'amount'         => $order->total,
                'currency'       => $order->currency,
                'status'         => 'paid',
                'paid_at'        => now(),
                'metadata'       => ['note' => 'Test payment (sandbox) - no real money'],
            ]);

            // 2) تحديث الطلب
            $order->status  = 'paid';
            $order->paid_at = now();
            $order->save();

            // 3) منح صلاحية لكل منتج في الطلب
            foreach ($order->items as $item) {
                if (!$item->product_id) {
                    continue;
                }

                UserEntitlement::firstOrCreate(
                    [
                        'user_id'    => $user->id,
                        'product_id' => $item->product_id,
                        'status'     => 'active',
                    ],
                    [
                        'order_id'      => $order->id,
                        'order_item_id' => $item->id,
                        'access_type'   => 'purchase',
                        'starts_at'     => now(),
                        'expires_at'    => null,
                    ]
                );
            }
        });

        return redirect()->route('orders.success', $order);
    }

    /**
     * 🎉 صفحة النجاح بعد الدفع
     */
    public function success(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->status !== 'paid') {
            return redirect()->route('orders.checkout', $order);
        }

        $order->load('items.product', 'payments');

        return view('orders.success', compact('order'));
    }

    /**
     * 📚 قائمة مشترياتي
     */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('items.product', 'payments')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    // ===== Helpers =====

    private function authorizeOrder(Order $order): void
    {
        if ($order->user_id !== auth()->id()) {
            abort(403, 'غير مصرح لك بالوصول إلى هذا الطلب.');
        }
    }

    private function redirectAfterPurchase(Product $product, string $message)
    {
        $content = $product->productable;

        if ($content instanceof Document) {
            return redirect()
                ->route('documents.show', $content)
                ->with('info', $message);
        }

        return redirect()->route('orders.index')->with('info', $message);
    }
}
