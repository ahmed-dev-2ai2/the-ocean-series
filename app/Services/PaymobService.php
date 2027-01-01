<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PaymobService
{
    protected string $baseUrl;
    protected ?string $apiKey;
    protected ?string $hmacSecret;
    protected ?string $cardIntegrationId;
    protected ?string $walletIntegrationId;
    protected ?string $iframeId;
    protected string $currency;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.paymob.base_url', 'https://accept.paymob.com/api'), '/');
        $this->apiKey = config('services.paymob.api_key');
        $this->hmacSecret = config('services.paymob.hmac_secret');
        $this->cardIntegrationId = config('services.paymob.card_integration_id');
        $this->walletIntegrationId = config('services.paymob.wallet_integration_id');
        $this->iframeId = config('services.paymob.iframe_id');
        $this->currency = (string) config('services.paymob.currency', 'EGP');
    }

    public function isConfigured(): bool
    {
        return ! empty($this->apiKey)
            && ! empty($this->hmacSecret)
            && ! empty($this->cardIntegrationId)
            && ! empty($this->iframeId);
    }

    public function authenticate(): string
    {
        $response = Http::timeout(20)->post("{$this->baseUrl}/auth/tokens", [
            'api_key' => $this->apiKey,
        ]);

        if (! $response->successful() || empty($response->json('token'))) {
            throw new RuntimeException('فشل الاتصال ببوابة الدفع Paymob (auth/tokens).');
        }

        return (string) $response->json('token');
    }

    public function registerOrder(string $authToken, Order $order, string $merchantOrderId): array
    {
        $amountCents = (int) round(((float) $order->total) * 100);

        $response = Http::timeout(20)->post("{$this->baseUrl}/ecommerce/orders", [
            'auth_token' => $authToken,
            'delivery_needed' => false,
            'amount_cents' => $amountCents,
            'currency' => $order->currency ?: $this->currency,
            'merchant_order_id' => $merchantOrderId,
            'items' => [],
        ]);

        if (! $response->successful() || empty($response->json('id'))) {
            throw new RuntimeException('فشل تسجيل الطلب في Paymob (ecommerce/orders).');
        }

        return $response->json();
    }

    public function requestPaymentKey(
        string $authToken,
        int $paymobOrderId,
        Order $order,
        User $user,
        string $method = 'card'
    ): string {
        $amountCents = (int) round(((float) $order->total) * 100);
        $integrationId = $method === 'wallet' && ! empty($this->walletIntegrationId)
            ? (int) $this->walletIntegrationId
            : (int) $this->cardIntegrationId;

        $nameParts = preg_split('/\s+/', trim((string) ($user->name ?? 'Student User')), 2);
        $firstName = $nameParts[0] ?: 'Student';
        $lastName = $nameParts[1] ?? 'Ocean';

        $response = Http::timeout(20)->post("{$this->baseUrl}/acceptance/payment_keys", [
            'auth_token' => $authToken,
            'amount_cents' => $amountCents,
            'expiration' => 3600,
            'order_id' => $paymobOrderId,
            'currency' => $order->currency ?: $this->currency,
            'integration_id' => $integrationId,
            'lock_order_when_paid' => true,
            'billing_data' => [
                'apartment' => 'NA',
                'email' => $user->email ?: 'student@example.com',
                'floor' => 'NA',
                'first_name' => $firstName,
                'street' => 'NA',
                'building' => 'NA',
                'phone_number' => $user->phone ?? '01000000000',
                'shipping_method' => 'NA',
                'postal_code' => 'NA',
                'city' => 'Qena',
                'country' => 'EG',
                'last_name' => $lastName,
                'state' => 'NA',
            ],
        ]);

        if (! $response->successful() || empty($response->json('token'))) {
            throw new RuntimeException('فشل توليد مفتاح الدفع من Paymob (acceptance/payment_keys).');
        }

        return (string) $response->json('token');
    }

    public function getIframeUrl(string $paymentToken): string
    {
        return "https://accept.paymob.com/api/acceptance/iframes/{$this->iframeId}?payment_token={$paymentToken}";
    }

    public function verifyHmac(array $obj, string $receivedHmac): bool
    {
        if (empty($this->hmacSecret) || empty($receivedHmac)) {
            return false;
        }

        $concatenated =
            ($obj['amount_cents'] ?? '') .
            ($obj['created_at'] ?? '') .
            ($obj['currency'] ?? '') .
            (($obj['error_occured'] ?? false) ? 'true' : 'false') .
            (($obj['has_parent_transaction'] ?? false) ? 'true' : 'false') .
            ($obj['id'] ?? '') .
            ($obj['integration_id'] ?? '') .
            (($obj['is_3d_secure'] ?? false) ? 'true' : 'false') .
            (($obj['is_auth'] ?? false) ? 'true' : 'false') .
            (($obj['is_capture'] ?? false) ? 'true' : 'false') .
            (($obj['is_refunded'] ?? false) ? 'true' : 'false') .
            (($obj['is_standalone_payment'] ?? false) ? 'true' : 'false') .
            (($obj['is_voided'] ?? false) ? 'true' : 'false') .
            ($obj['order']['id'] ?? '') .
            ($obj['owner'] ?? '') .
            (($obj['pending'] ?? false) ? 'true' : 'false') .
            ($obj['source_data']['pan'] ?? '') .
            ($obj['source_data']['sub_type'] ?? '') .
            ($obj['source_data']['type'] ?? '') .
            (($obj['success'] ?? false) ? 'true' : 'false');

        $calculated = hash_hmac('sha512', $concatenated, $this->hmacSecret);

        return hash_equals($calculated, $receivedHmac);
    }
}
