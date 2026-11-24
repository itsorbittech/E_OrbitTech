<?php

namespace App\Models;

use App\Traits\PrefixedId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PosShift extends PrefixedModel
{
    use SoftDeletes;

    protected $table = 'pos_shifts';

    protected $fillable = [
        'company_id',
        'pos_device_id',
        'user_id',
        'status',
        'opened_at',
        'closed_at',
        'opening_float',
        'expected_cash',
        'actual_cash',
        'cash_variance',
        'total_sales',
        'total_refunds',
        'transaction_count',
        'z_report',
    ];

    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
            'opening_float' => 'decimal:4',
            'expected_cash' => 'decimal:4',
            'actual_cash' => 'decimal:4',
            'cash_variance' => 'decimal:4',
            'total_sales' => 'decimal:4',
            'total_refunds' => 'decimal:4',
            'transaction_count' => 'integer',
            'z_report' => 'json',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id', '_id');
    }

    public function posDevice(): BelongsTo
    {
        return $this->belongsTo(PosDevice::class, 'pos_device_id', '_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', '_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(PosTransaction::class, 'pos_shift_id', '_id');
    }

    public function cashDrawers(): HasMany
    {
        return $this->hasMany(CashDrawer::class, 'pos_shift_id', '_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'pos_shift_id', '_id');
    }

    protected function getIdPrefix(): string
    {
        return 'psh';
    }
}