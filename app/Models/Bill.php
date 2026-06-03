<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bill extends Model
{
    protected $fillable = [
        'patient_id',
        'date',
        'total_amount',
        'payment_status',
        'invoice_number',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'total_amount' => 'decimal:2',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function billDetails(): HasMany
    {
        return $this->hasMany(BillDetail::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getPaidAmountAttribute(): float
    {
        return (float) ($this->relationLoaded('payments')
            ? $this->payments->sum('amount')
            : $this->payments()->sum('amount'));
    }

    public function getOutstandingBalanceAttribute(): float
    {
        return max(0, $this->total_amount - $this->paid_amount);
    }

    public static function generateInvoiceNumber(): string
    {
        $year = now()->format('Y');
        $month = now()->format('m');
        $lastBill = self::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->orderBy('id', 'desc')
            ->first();

        $sequence = 1;
        if ($lastBill && $lastBill->invoice_number) {
            $parts = explode('-', $lastBill->invoice_number);
            $lastSeq = isset($parts[2]) ? (int) $parts[2] : 0;
            $sequence = $lastSeq + 1;
        }

        return sprintf('INV-%s%s-%04d', $year, $month, $sequence);
    }
}
