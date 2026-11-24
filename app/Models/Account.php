<?php

namespace App\Models;

use App\Traits\PrefixedId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Account extends PrefixedModel
{
    use SoftDeletes;

    protected $table = 'accounts';

    protected $fillable = [
        'company_id',
        'code',
        'name',
        'name_ur',
        'type',
        'sub_type',
        'parent_id',
        'currency',
        'is_control',
        'is_active',
        'opening_balance',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'is_control' => 'boolean',
            'is_active' => 'boolean',
            'opening_balance' => 'decimal:4',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id', '_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'parent_id', '_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Account::class, 'parent_id', '_id');
    }

    public function journalLines(): HasMany
    {
        return $this->hasMany(JournalLine::class, 'account_id', '_id');
    }

    protected function getIdPrefix(): string
    {
        return 'acc';
    }
}