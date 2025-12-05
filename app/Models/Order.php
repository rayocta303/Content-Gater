<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Order extends Model
{
    protected $fillable = [
        'content_id',
        'amount',
        'currency',
        'status',
        'gateway',
        'gateway_order_id',
        'gateway_transaction_id',
        'email',
        'telegram_username',
        'telegram_chat_id',
        'delivery_method',
        'access_token',
        'token_expires_at',
        'email_sent',
        'telegram_sent',
        'access_count',
        'last_accessed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'token_expires_at' => 'datetime',
            'last_accessed_at' => 'datetime',
            'email_sent' => 'boolean',
            'telegram_sent' => 'boolean',
            'access_count' => 'integer',
        ];
    }

    public function content(): BelongsTo
    {
        return $this->belongsTo(Content::class);
    }

    public function generateAccessToken(): void
    {
        $this->access_token = Str::uuid()->toString();
        
        $content = $this->content;
        if ($content && $content->expiry_hours) {
            $this->token_expires_at = Carbon::now()->addHours($content->expiry_hours);
        } else {
            $this->token_expires_at = null;
        }
        
        $this->save();
    }

    public function isTokenValid(): bool
    {
        if (!$this->access_token) {
            return false;
        }

        if ($this->status !== 'paid') {
            return false;
        }

        if ($this->token_expires_at && Carbon::now()->isAfter($this->token_expires_at)) {
            return false;
        }

        return true;
    }

    public function recordAccess(): void
    {
        $this->increment('access_count');
        $this->update(['last_accessed_at' => Carbon::now()]);
    }

    public function getFormattedAmountAttribute(): string
    {
        $symbols = [
            'USD' => '$',
            'IDR' => 'Rp',
            'EUR' => '€',
            'GBP' => '£',
        ];
        $symbol = $symbols[$this->currency] ?? $this->currency . ' ';
        
        if ($this->currency === 'IDR') {
            return $symbol . number_format($this->amount, 0, ',', '.');
        }
        return $symbol . number_format($this->amount, 2);
    }

    public function getAccessUrlAttribute(): string
    {
        return url('/access/' . $this->access_token);
    }

    public function getDeliveryStatusAttribute(): string
    {
        if ($this->delivery_method === 'both') {
            $email = $this->email_sent ? '✓' : '✗';
            $telegram = $this->telegram_sent ? '✓' : '✗';
            return "Email: {$email} | Telegram: {$telegram}";
        }
        
        if ($this->delivery_method === 'email') {
            return $this->email_sent ? 'Sent' : 'Pending';
        }
        
        return $this->telegram_sent ? 'Sent' : 'Pending';
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
