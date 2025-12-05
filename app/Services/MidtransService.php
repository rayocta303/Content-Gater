<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $serverKey;
    protected string $clientKey;
    protected bool $isProduction;
    protected string $apiUrl;
    protected string $snapUrl;

    public function __construct()
    {
        $this->serverKey = Setting::get('midtrans_server_key') ?? '';
        $this->clientKey = Setting::get('midtrans_client_key') ?? '';
        $this->isProduction = (Setting::get('midtrans_is_production') ?? '0') === '1';
        
        $this->apiUrl = $this->isProduction 
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
            
        $this->snapUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1'
            : 'https://app.sandbox.midtrans.com/snap/v1';
    }

    public function isConfigured(): bool
    {
        return !empty($this->serverKey) && !empty($this->clientKey);
    }

    public function getClientKey(): string
    {
        return $this->clientKey;
    }

    public function getSnapUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function createTransaction(Order $order): ?array
    {
        if (!$this->isConfigured()) {
            Log::warning('Midtrans not configured');
            return null;
        }

        $content = $order->content;
        $orderId = 'ORDER-' . $order->id . '-' . time();
        
        $currency = strtoupper($order->currency);
        $amount = (float) $order->amount;
        
        if ($currency !== 'IDR') {
            $currencyService = new CurrencyService();
            $amount = $currencyService->convertToIDR($amount, $currency);
        }
        
        $grossAmount = (int) $amount;
        
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => [
                [
                    'id' => 'content-' . $content->id,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => substr($content->title, 0, 50),
                ]
            ],
            'customer_details' => [
                'email' => $order->email ?? 'customer@example.com',
            ],
            'callbacks' => [
                'finish' => url('/payment/success/' . $order->id),
            ],
        ];

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->post("{$this->snapUrl}/transactions", $params);

            if ($response->successful()) {
                $data = $response->json();
                
                $order->update([
                    'gateway' => 'midtrans',
                    'gateway_order_id' => $orderId,
                ]);

                return [
                    'token' => $data['token'],
                    'redirect_url' => $data['redirect_url'],
                ];
            }

            Log::error('Midtrans API error: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('Midtrans error: ' . $e->getMessage());
            return null;
        }
    }

    public function verifySignature(array $data): bool
    {
        $orderId = $data['order_id'] ?? '';
        $statusCode = $data['status_code'] ?? '';
        $grossAmount = $data['gross_amount'] ?? '';
        $signature = $data['signature_key'] ?? '';

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        return $signature === $expectedSignature;
    }

    public function handleNotification(array $data): ?Order
    {
        if (!$this->verifySignature($data)) {
            Log::warning('Invalid Midtrans signature');
            return null;
        }

        $gatewayOrderId = $data['order_id'] ?? '';
        $transactionStatus = $data['transaction_status'] ?? '';
        $transactionId = $data['transaction_id'] ?? '';

        $order = Order::where('gateway_order_id', $gatewayOrderId)->first();

        if (!$order) {
            Log::warning('Order not found for Midtrans: ' . $gatewayOrderId);
            return null;
        }

        $order->update(['gateway_transaction_id' => $transactionId]);

        if (in_array($transactionStatus, ['capture', 'settlement'])) {
            $order->update(['status' => 'paid']);
            $order->generateAccessToken();
            return $order;
        }

        if (in_array($transactionStatus, ['deny', 'cancel', 'expire'])) {
            $order->update(['status' => 'failed']);
        }

        return null;
    }
}
