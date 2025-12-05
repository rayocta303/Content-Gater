<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected string $botToken;
    protected string $apiUrl = 'https://api.telegram.org/bot';

    public function __construct()
    {
        $this->botToken = Setting::get('telegram_bot_token', '');
    }

    public function isConfigured(): bool
    {
        return !empty($this->botToken);
    }

    public function sendAccessLink(Order $order): bool
    {
        if (!$this->isConfigured()) {
            Log::warning('Telegram bot not configured');
            return false;
        }

        if (!$order->telegram_chat_id) {
            Log::warning('No Telegram chat ID for order: ' . $order->id);
            return false;
        }

        $content = $order->content;
        $siteName = Setting::get('site_name', 'Donate to Unlock');
        
        $expiryText = $order->token_expires_at 
            ? "⏰ Link expires: " . $order->token_expires_at->format('M d, Y H:i') . " UTC"
            : "✅ No expiration - access anytime";

        $message = "🎉 *Payment Successful!*\n\n";
        $message .= "Thank you for your donation!\n\n";
        $message .= "📦 *Content:* {$content->title}\n";
        $message .= "💰 *Amount:* {$order->formatted_amount}\n\n";
        $message .= "{$expiryText}\n\n";
        $message .= "👇 Click below to access your content:";

        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => '🔓 Access Content', 'url' => $order->access_url]
                ]
            ]
        ];

        try {
            $response = Http::post("{$this->apiUrl}{$this->botToken}/sendMessage", [
                'chat_id' => $order->telegram_chat_id,
                'text' => $message,
                'parse_mode' => 'Markdown',
                'reply_markup' => json_encode($keyboard),
            ]);

            if ($response->successful()) {
                $order->update(['telegram_sent' => true]);
                return true;
            }

            Log::error('Telegram API error: ' . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error('Telegram send error: ' . $e->getMessage());
            return false;
        }
    }

    public function getChatIdFromUsername(string $username): ?string
    {
        return null;
    }

    public function handleWebhook(array $data): void
    {
        if (!isset($data['message'])) {
            return;
        }

        $message = $data['message'];
        $chatId = $message['chat']['id'] ?? null;
        $text = $message['text'] ?? '';
        $username = $message['from']['username'] ?? null;

        if ($text === '/start' && $chatId) {
            $this->sendWelcomeMessage($chatId);
            
            if ($username) {
                $orders = Order::where('telegram_username', '@' . $username)
                    ->orWhere('telegram_username', $username)
                    ->whereNull('telegram_chat_id')
                    ->get();

                foreach ($orders as $order) {
                    $order->update(['telegram_chat_id' => $chatId]);
                    
                    if ($order->status === 'paid' && !$order->telegram_sent) {
                        $this->sendAccessLink($order);
                    }
                }
            }
        }
    }

    protected function sendWelcomeMessage(string $chatId): void
    {
        $siteName = Setting::get('site_name', 'Donate to Unlock');
        $message = "👋 Welcome to *{$siteName}*!\n\n";
        $message .= "You're now connected. When you make a donation, your access link will be sent here automatically.\n\n";
        $message .= "🔔 Keep notifications on to receive your content!";

        try {
            Http::post("{$this->apiUrl}{$this->botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown',
            ]);
        } catch (\Exception $e) {
            Log::error('Telegram welcome error: ' . $e->getMessage());
        }
    }

    public function setWebhook(string $url): bool
    {
        if (!$this->isConfigured()) {
            return false;
        }

        try {
            $response = Http::post("{$this->apiUrl}{$this->botToken}/setWebhook", [
                'url' => $url,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Telegram webhook error: ' . $e->getMessage());
            return false;
        }
    }
}
