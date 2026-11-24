<?php

namespace App\Models;

use App\Traits\PrefixedId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends PrefixedModel
{
    use SoftDeletes;

    protected $table = 'companies';

    protected $fillable = [
        'tenant_id',
        'name',
        'legal_name',
        'ntn',
        'strn',
        'address',
        'phone',
        'email',
        'website',
        'logo',
        'currency',
        'timezone',
        'fiscal_year_start',
        'is_active',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'fiscal_year_start' => 'integer',
            'is_active' => 'boolean',
            'settings' => 'json',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', '_id');
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'company_id', '_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'company_id', '_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'company_id', '_id');
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class, 'company_id', '_id');
    }

    public function suppliers(): HasMany
    {
        return $this->hasMany(Supplier::class, 'company_id', '_id');
    }

    protected function getIdPrefix(): string
    {
        return 'com';
    }
}