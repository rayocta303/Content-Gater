<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    public static function get(string $key, $default = null)
    {
        return Cache::remember("setting.{$key}", 3600, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    public static function set(string $key, $value, string $group = 'general'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
        
        Cache::forget("setting.{$key}");
    }

    public static function getGroup(string $group): array
    {
        return static::where('group', $group)
            ->pluck('value', 'key')
            ->toArray();
    }

    public static function setMany(array $settings, string $group = 'general'): void
    {
        foreach ($settings as $key => $value) {
            static::set($key, $value, $group);
        }
    }

    public static function getDefaults(): array
    {
        return [
            'site_name' => 'Donate to Unlock',
            'site_description' => 'Unlock premium content with a donation',
            'default_currency' => 'USD',
            'midtrans_server_key' => '',
            'midtrans_client_key' => '',
            'midtrans_is_production' => '0',
            'paypal_client_id' => '',
            'paypal_client_secret' => '',
            'paypal_is_production' => '0',
            'telegram_bot_token' => '',
            'telegram_bot_username' => '',
            'smtp_host' => '',
            'smtp_port' => '587',
            'smtp_username' => '',
            'smtp_password' => '',
            'smtp_encryption' => 'tls',
            'smtp_from_email' => '',
            'smtp_from_name' => '',
            'default_expiry_type' => 'none',
            'platform_fee_percent' => '0',
            'exchange_rate_usd_to_idr' => '16000',
            'exchange_rate_eur_to_idr' => '17500',
            'exchange_rate_gbp_to_idr' => '20000',
        ];
    }
}
