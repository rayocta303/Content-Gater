<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaypalService
{
    protected string $clientId;
    protected string $clientSecret;
    protected bool $isProduction;
    protected string $apiUrl;

    public function __construct()
    {
        $this->clientId = Setting::get('paypal_client_id') ?? '';
        $this->clientSecret = Setting::get('paypal_client_secret') ?? '';
        $this->isProduction = (Setting::get('paypal_is_production') ?? '0') === '1';
        
        $this->apiUrl = $this->isProduction 
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    public function isConfigured(): bool
    {
        return !empty($this->clientId) && !empty($this->clientSecret);
    }

    public function getClientId(): string
    {
        return $this->clientId;
    }

    protected function getAccessToken(): ?string
    {
        try {
            $response = Http::withBasicAuth($this->clientId, $this->clientSecret)
                ->asForm()
                ->post("{$this->apiUrl}/v1/oauth2/token", [
                    'grant_type' => 'client_credentials',
                ]);

            if ($response->successful()) {
                return $response->json()['access_token'];
            }

            Log::error('PayPal auth error: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('PayPal auth exception: ' . $e->getMessage());
            return null;
        }
    }

    public function createOrder(Order $order): ?array
    {
        if (!$this->isConfigured()) {
            Log::warning('PayPal not configured');
            return null;
        }

        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            return null;
        }

        $content = $order->content;
        $currency = strtoupper($order->currency);
        
        if ($currency === 'IDR') {
            $currency = 'USD';
            $amount = number_format($order->amount / 15000, 2, '.', '');
        } else {
            $amount = number_format($order->amount, 2, '.', '');
        }

        $params = [
            'intent' => 'CAPTURE',
            'purchase_units' => [
                [
                    'reference_id' => 'order-' . $order->id,
                    'description' => substr($content->title, 0, 127),
                    'amount' => [
                        'currency_code' => $currency,
                        'value' => $amount,
                    ],
                ]
            ],
            'application_context' => [
                'return_url' => url('/payment/paypal/capture/' . $order->id),
                'cancel_url' => url('/donate/' . $content->id . '?cancelled=1'),
                'brand_name' => Setting::get('site_name', 'Donate to Unlock'),
                'user_action' => 'PAY_NOW',
            ],
        ];

        try {
            $response = Http::withToken($accessToken)
                ->post("{$this->apiUrl}/v2/checkout/orders", $params);

            if ($response->successful()) {
                $data = $response->json();
                
                $order->update([
                    'gateway' => 'paypal',
                    'gateway_order_id' => $data['id'],
                ]);

                $approveLink = collect($data['links'])->firstWhere('rel', 'approve');
                
                return [
                    'id' => $data['id'],
                    'approve_url' => $approveLink['href'] ?? null,
                ];
            }

            Log::error('PayPal create order error: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('PayPal error: ' . $e->getMessage());
            return null;
        }
    }

    public function captureOrder(string $paypalOrderId): ?array
    {
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            return null;
        }

        try {
            $response = Http::withToken($accessToken)
                ->post("{$this->apiUrl}/v2/checkout/orders/{$paypalOrderId}/capture");

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('PayPal capture error: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('PayPal capture exception: ' . $e->getMessage());
            return null;
        }
    }

    public function handleCapture(Order $order, string $paypalOrderId): bool
    {
        $result = $this->captureOrder($paypalOrderId);

        if (!$result) {
            return false;
        }

        $status = $result['status'] ?? '';
        
        if ($status === 'COMPLETED') {
            $captureId = $result['purchase_units'][0]['payments']['captures'][0]['id'] ?? null;
            
            $order->update([
                'status' => 'paid',
                'gateway_transaction_id' => $captureId,
            ]);
            
            $order->generateAccessToken();
            return true;
        }

        return false;
    }
}
