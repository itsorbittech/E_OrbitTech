<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Invoice extends PrefixedModel
{
    use HasFactory;

    protected $table = 'invoices';

    protected $primaryKey = '_id';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'company_id',
        'invoice_number',
        'customer_id',
        'dn_id',
        'order_id',
        'pos_shift_id',
        'currency',
        'exchange_rate',
        'invoice_date',
        'due_date',
        'status',
        'fbr_invoice_number',
        'fbr_qr_code',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'paid_amount',
        'rounding_adjustment',
        'journal_entry_id',
        'fbr_response',
    ];

    protected function casts(): array
    {
        return [
            'exchange_rate' => 'decimal:6',
            'invoice_date' => 'date',
            'due_date' => 'date',
            'subtotal' => 'decimal:4',
            'tax_amount' => 'decimal:4',
            'discount_amount' => 'decimal:4',
            'total_amount' => 'decimal:4',
            'paid_amount' => 'decimal:4',
            'rounding_adjustment' => 'decimal:4',
            'fbr_response' => 'json',
        ];
    }

    protected function getIdPrefix(): string
    {
        return 'inv';
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id', '_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function deliveryNote(): BelongsTo
    {
        return $this->belongsTo(DeliveryNote::class, 'dn_id', '_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function posShift(): BelongsTo
    {
        return $this->belongsTo(PosShift::class, 'pos_shift_id', '_id');
    }

    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class, 'journal_entry_id', '_id');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(InvoiceLine::class, 'invoice_id', '_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Invoice $invoice) {
            if (empty($invoice->invoice_number)) {
                $invoice->invoice_number = 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
            }
        });

        // No foreign keys or cascades exist in this schema, so deleting an
        // invoice would orphan its line items. Delete them one by one so any
        // model events on the children still fire.
        static::deleting(function (Invoice $invoice): void {
            foreach ($invoice->items()->get() as $item) {
                $item->delete();
            }
        });
    }
}