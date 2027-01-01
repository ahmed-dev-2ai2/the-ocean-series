<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\UserEntitlement;
use App\Services\PaymobService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymobWebhookController extends Controller
{
    public function handle(Request $request, PaymobService $paymob)
    {
        $payload = $request->all();
        $obj = $payload['obj'] ?? [];
        $hmac = (string) ($request->query('hmac') ?: $request->input('hmac', ''));

        if (empty($obj) || ! $paymob->verifyHmac($obj, $hmac)) {
            Log::warning('Paymob webhook invalid HMAC', ['ip' => $request->ip()]);
            return response()->json(['message' => 'Invalid HMAC'], 403);
        }

        $merchantOrderId = $obj['order']['merchant_order_id'] ?? null;
        $paymobOrderId = $obj['order']['id'] ?? null;
        $transactionId = (string) ($obj['id'] ?? '');
        $success = (bool) ($obj['success'] ?? false);
        $pending = (bool) ($obj['pending'] ?? false);

        $payment = Payment::where('gateway', 'paymob')
            ->when($merchantOrderId, fn ($q) => $q->where('reference', $merchantOrderId))
            ->when(! $merchantOrderId && $paymobOrderId, fn ($q) => $q->where('transaction_id', (string) $paymobOrderId))
            ->first();

        if (! $payment) {
            Log::warning('Paymob webhook payment not found', [
                'merchant_order_id' => $merchantOrderId,
                'paymob_order_id' => $paymobOrderId,
            ]);
            return response()->json(['message' => 'Payment not found'], 200);
        }

        if ($payment->status === 'paid') {
            return response()->json(['message' => 'Already processed'], 200);
        }

        if ($success && ! $pending) {
            DB::transaction(function () use ($payment, $transactionId, $paymobOrderId, $obj) {
                $existingMeta = is_array($payment->metadata) ? $payment->metadata : [];

                $payment->update([
                    'status' => 'paid',
                    'transaction_id' => $transactionId ?: $payment->transaction_id,
                    'paid_at' => now(),
                    'metadata' => array_merge($existingMeta, [
                        'hmac_verified' => true,
                        'paymob_order_id' => $paymobOrderId,
                        'paymob_transaction_id' => $transactionId,
                        'raw' => $obj,
                    ]),
                ]);

                $order = Order::with('items')->find($payment->order_id);
                if ($order && $order->status !== 'paid') {
                    $order->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                    ]);

                    foreach ($order->items as $item) {
                        UserEntitlement::firstOrCreate(
                            [
                                'user_id' => $order->user_id,
                                'product_id' => $item->product_id,
                                'order_id' => $order->id,
                            ],
                            [
                                'order_item_id' => $item->id,
                                'access_type' => 'lifetime',
                                'starts_at' => now(),
                                'expires_at' => null,
                                'status' => 'active',
                            ]
                        );
                    }
                }
            });
        } elseif (! $pending && ! $success) {
            $existingMeta = is_array($payment->metadata) ? $payment->metadata : [];
            $payment->update([
                'status' => 'failed',
                'transaction_id' => $transactionId ?: $payment->transaction_id,
                'metadata' => array_merge($existingMeta, [
                    'hmac_verified' => true,
                    'paymob_order_id' => $paymobOrderId,
                    'paymob_transaction_id' => $transactionId,
                    'raw' => $obj,
                ]),
            ]);
        }

        return response()->json(['message' => 'OK'], 200);
    }

    public function callback(Request $request)
    {
        $success = filter_var($request->query('success', 'false'), FILTER_VALIDATE_BOOLEAN);

        if ($success) {
            return redirect()->route('library.index')
                ->with('success', 'تمت عملية الدفع بنجاح! أصبحت منتجاتك متاحة في مكتبتك.');
        }

        return redirect()->route('orders.index')
            ->with('error', 'لم تكتمل عملية الدفع، يمكنك المحاولة مرة أخرى.');
    }
}
