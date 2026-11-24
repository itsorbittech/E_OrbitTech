<?php

namespace App\Models;

use App\Traits\PrefixedId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashDrawer extends PrefixedModel
{
    protected $table = 'cash_drawers';

    protected $fillable = [
        'pos_shift_id',
        'denomination',
        'count',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'count' => 'integer',
            'amount' => 'decimal:4',
        ];
    }

    public function posShift(): BelongsTo
    {
        return $this->belongsTo(PosShift::class, 'pos_shift_id', '_id');
    }

    protected function getIdPrefix(): string
    {
        return 'csd';
    }
}