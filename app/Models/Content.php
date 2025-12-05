<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Content extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'currency',
        'file_path',
        'file_type',
        'file_size',
        'preview_path',
        'preview_type',
        'expiry_type',
        'custom_expiry_hours',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'file_size' => 'integer',
            'custom_expiry_hours' => 'integer',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        $symbols = [
            'USD' => '$',
            'IDR' => 'Rp',
            'EUR' => '€',
            'GBP' => '£',
        ];
        $symbol = $symbols[$this->currency] ?? $this->currency . ' ';
        
        if ($this->currency === 'IDR') {
            return $symbol . number_format($this->price, 0, ',', '.');
        }
        return $symbol . number_format($this->price, 2);
    }

    public function getExpiryHoursAttribute(): ?int
    {
        return match($this->expiry_type) {
            'none' => null,
            '24h' => 24,
            '48h' => 48,
            '72h' => 72,
            'custom' => $this->custom_expiry_hours,
            default => null,
        };
    }

    public function getFileSizeFormattedAttribute(): string
    {
        if (!$this->file_size) return 'Unknown';
        
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = $this->file_size;
        $i = 0;
        
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
