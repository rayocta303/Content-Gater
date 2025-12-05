<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\AdminUser;
use App\Models\Content;
use App\Models\Order;
use App\Models\Setting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        AdminUser::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        $settings = [
            'site_name' => 'Donate to Unlock',
            'site_description' => 'Support creators and unlock exclusive digital content',
            'default_currency' => 'USD',
            'default_expiry_type' => 'none',
            'platform_fee_percent' => '0',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        $content1 = Content::create([
            'title' => 'Premium Photography Pack',
            'description' => 'A collection of 50 high-resolution stock photos for commercial use. Perfect for websites, marketing materials, and social media.',
            'price' => 29.99,
            'currency' => 'USD',
            'file_path' => 'contents/sample-photo-pack.zip',
            'file_type' => 'application/zip',
            'file_size' => 52428800,
            'expiry_type' => 'none',
            'is_active' => true,
        ]);

        $content2 = Content::create([
            'title' => 'Web Development Course',
            'description' => 'Complete video course covering HTML, CSS, JavaScript, and React. 10+ hours of content with source code included.',
            'price' => 49.99,
            'currency' => 'USD',
            'file_path' => 'contents/web-dev-course.zip',
            'file_type' => 'application/zip',
            'file_size' => 1073741824,
            'expiry_type' => '72h',
            'is_active' => true,
        ]);

        $content3 = Content::create([
            'title' => 'E-Book: Digital Marketing Guide',
            'description' => 'Comprehensive guide to digital marketing strategies for 2025. Learn SEO, social media marketing, and paid advertising.',
            'price' => 19.99,
            'currency' => 'USD',
            'file_path' => 'contents/marketing-ebook.pdf',
            'file_type' => 'application/pdf',
            'file_size' => 5242880,
            'expiry_type' => 'none',
            'is_active' => true,
        ]);

        $content4 = Content::create([
            'title' => 'Paket Template Desain',
            'description' => 'Koleksi 100+ template desain untuk Canva dan Photoshop. Cocok untuk bisnis dan media sosial.',
            'price' => 150000,
            'currency' => 'IDR',
            'file_path' => 'contents/design-templates.zip',
            'file_type' => 'application/zip',
            'file_size' => 209715200,
            'expiry_type' => '24h',
            'is_active' => true,
        ]);

        $content5 = Content::create([
            'title' => 'Music Production Kit',
            'description' => 'Professional music production samples, loops, and presets. Compatible with all major DAWs.',
            'price' => 39.99,
            'currency' => 'USD',
            'file_path' => 'contents/music-kit.zip',
            'file_type' => 'application/zip',
            'file_size' => 314572800,
            'expiry_type' => 'custom',
            'custom_expiry_hours' => 168,
            'is_active' => true,
        ]);

        Content::create([
            'title' => 'Inactive Content Example',
            'description' => 'This content is not active and should not appear on the public page.',
            'price' => 9.99,
            'currency' => 'USD',
            'file_path' => 'contents/inactive.zip',
            'file_type' => 'application/zip',
            'file_size' => 1048576,
            'expiry_type' => 'none',
            'is_active' => false,
        ]);

        Order::create([
            'content_id' => $content1->id,
            'email' => 'john@example.com',
            'delivery_method' => 'email',
            'amount' => 29.99,
            'currency' => 'USD',
            'gateway' => 'paypal',
            'gateway_transaction_id' => 'PAYPAL-TXN-001',
            'status' => 'paid',
            'access_token' => bin2hex(random_bytes(32)),
            'token_expires_at' => null,
            'email_sent' => true,
            'access_count' => 2,
        ]);

        Order::create([
            'content_id' => $content2->id,
            'email' => 'jane@example.com',
            'telegram_username' => '@jane_doe',
            'telegram_chat_id' => '123456789',
            'delivery_method' => 'both',
            'amount' => 49.99,
            'currency' => 'USD',
            'gateway' => 'midtrans',
            'gateway_transaction_id' => 'MT-TXN-002',
            'status' => 'paid',
            'access_token' => bin2hex(random_bytes(32)),
            'token_expires_at' => now()->addHours(72),
            'email_sent' => true,
            'telegram_sent' => true,
            'access_count' => 5,
        ]);

        Order::create([
            'content_id' => $content3->id,
            'telegram_username' => '@telegram_user',
            'telegram_chat_id' => '987654321',
            'delivery_method' => 'telegram',
            'amount' => 19.99,
            'currency' => 'USD',
            'gateway' => 'paypal',
            'gateway_transaction_id' => 'PAYPAL-TXN-003',
            'status' => 'paid',
            'access_token' => bin2hex(random_bytes(32)),
            'token_expires_at' => null,
            'telegram_sent' => true,
            'access_count' => 1,
        ]);

        Order::create([
            'content_id' => $content4->id,
            'email' => 'budi@example.com',
            'delivery_method' => 'email',
            'amount' => 150000,
            'currency' => 'IDR',
            'gateway' => 'midtrans',
            'status' => 'pending',
            'email_sent' => false,
        ]);

        Order::create([
            'content_id' => $content5->id,
            'email' => 'expired@example.com',
            'delivery_method' => 'email',
            'amount' => 39.99,
            'currency' => 'USD',
            'gateway' => 'paypal',
            'gateway_transaction_id' => 'PAYPAL-TXN-005',
            'status' => 'paid',
            'access_token' => bin2hex(random_bytes(32)),
            'token_expires_at' => now()->subHours(24),
            'email_sent' => true,
            'access_count' => 3,
        ]);
    }
}
