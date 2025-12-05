<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailService
{
    public function sendAccessLink(Order $order, string $locale = 'en'): bool
    {
        if (!$order->email) {
            Log::warning('No email for order: ' . $order->id);
            return false;
        }

        $content = $order->content;
        $siteName = Setting::get('site_name', 'Donate to Unlock');
        
        $expiryText = $order->token_expires_at 
            ? ($locale === 'id' 
                ? "Link berlaku hingga: " . $order->token_expires_at->format('d M Y H:i') . " UTC"
                : "Link expires: " . $order->token_expires_at->format('M d, Y H:i') . " UTC")
            : ($locale === 'id' 
                ? "Tidak ada batas waktu - akses kapan saja"
                : "No expiration - access anytime");

        $subject = $locale === 'id' 
            ? "🎉 Pembayaran Berhasil - Akses Konten Anda"
            : "🎉 Payment Successful - Access Your Content";

        $data = [
            'order' => $order,
            'content' => $content,
            'siteName' => $siteName,
            'expiryText' => $expiryText,
            'accessUrl' => $order->access_url,
            'locale' => $locale,
        ];

        try {
            Mail::send('emails.access-link', $data, function ($message) use ($order, $subject, $siteName) {
                $fromEmail = Setting::get('smtp_from_email', config('mail.from.address'));
                $fromName = Setting::get('smtp_from_name', $siteName);
                
                $message->to($order->email)
                    ->from($fromEmail, $fromName)
                    ->subject($subject);
            });

            $order->update(['email_sent' => true]);
            return true;
        } catch (\Exception $e) {
            Log::error('Email send error: ' . $e->getMessage());
            return false;
        }
    }

    public function isConfigured(): bool
    {
        $host = Setting::get('smtp_host', '');
        return !empty($host);
    }

    public function updateMailConfig(): void
    {
        $host = Setting::get('smtp_host', '');
        if (empty($host)) {
            return;
        }

        config([
            'mail.mailers.smtp.host' => $host,
            'mail.mailers.smtp.port' => Setting::get('smtp_port', '587'),
            'mail.mailers.smtp.username' => Setting::get('smtp_username', ''),
            'mail.mailers.smtp.password' => Setting::get('smtp_password', ''),
            'mail.mailers.smtp.encryption' => Setting::get('smtp_encryption', 'tls'),
            'mail.from.address' => Setting::get('smtp_from_email', 'noreply@example.com'),
            'mail.from.name' => Setting::get('smtp_from_name', 'Donate to Unlock'),
        ]);
    }
}
