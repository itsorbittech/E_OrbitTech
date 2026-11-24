<?php

namespace App\Models;

use App\Traits\PrefixedId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Batch extends PrefixedModel
{
    use SoftDeletes;

    protected $table = 'batches';

    protected $fillable = [
        'company_id',
        'product_id',
        'variant_id',
        'batch_number',
        'serial_numbers',
        'received_date',
        'expiry_date',
        'unit_cost',
        'supplier_id',
        'grn_id',
        'status',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'received_date' => 'date',
            'expiry_date' => 'date',
            'unit_cost' => 'decimal:4',
            'serial_numbers' => 'json',
            'metadata' => 'json',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id', '_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', '_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id', '_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', '_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'batch_id', '_id');
    }

    public function invoiceLines(): HasMany
    {
        return $this->hasMany(InvoiceLine::class, 'batch_id', '_id');
    }

    protected function getIdPrefix(): string
    {
        return 'bat';
    }
}