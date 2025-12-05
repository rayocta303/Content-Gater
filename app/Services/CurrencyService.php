<?php

namespace App\Services;

use App\Models\Setting;

class CurrencyService
{
    protected const MIDTRANS_MIN_AMOUNT = 10000;
    
    protected array $defaultRates = [
        'USD' => 16000,
        'EUR' => 17500,
        'GBP' => 20000,
        'IDR' => 1,
    ];

    public function getExchangeRate(string $currency): float
    {
        $currency = strtoupper($currency);
        
        if ($currency === 'IDR') {
            return 1.0;
        }
        
        $settingKey = 'exchange_rate_' . strtolower($currency) . '_to_idr';
        $rate = Setting::get($settingKey);
        
        if ($rate !== null && is_numeric($rate) && (float) $rate > 0) {
            return (float) $rate;
        }

        return $this->defaultRates[$currency] ?? 16000;
    }

    public function convertToIDR(float $amount, string $fromCurrency): int
    {
        $fromCurrency = strtoupper($fromCurrency);
        
        if ($fromCurrency === 'IDR') {
            $converted = (int) round($amount);
        } else {
            $rate = $this->getExchangeRate($fromCurrency);
            $converted = (int) round($amount * $rate);
        }
        
        if ($converted < self::MIDTRANS_MIN_AMOUNT) {
            return self::MIDTRANS_MIN_AMOUNT;
        }
        
        return $converted;
    }

    public function convertFromIDR(float $amountIDR, string $toCurrency): float
    {
        $toCurrency = strtoupper($toCurrency);
        
        if ($toCurrency === 'IDR') {
            return $amountIDR;
        }

        $rate = $this->getExchangeRate($toCurrency);
        return round($amountIDR / $rate, 2);
    }

    public function formatAmount(float $amount, string $currency): string
    {
        $symbols = [
            'USD' => '$',
            'IDR' => 'Rp',
            'EUR' => '€',
            'GBP' => '£',
        ];

        $symbol = $symbols[strtoupper($currency)] ?? $currency . ' ';

        if (strtoupper($currency) === 'IDR') {
            return $symbol . number_format($amount, 0, ',', '.');
        }

        return $symbol . number_format($amount, 2);
    }
}
