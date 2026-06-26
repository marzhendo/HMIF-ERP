<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'name', 'category', 'quantity',
        'condition', 'status', 'notes',
    ];

    const CONDITIONS = ['baik', 'rusak_ringan', 'rusak_berat'];
    const STATUSES   = ['available', 'borrowed', 'maintenance'];

    public function loans(): HasMany
    {
        return $this->hasMany(AssetLoan::class);
    }

    public function activeLoans(): HasMany
    {
        return $this->hasMany(AssetLoan::class)->whereNull('returned_at');
    }

    public function isAvailable(): bool
    {
        if ($this->status === 'maintenance') {
            return false;
        }

        return $this->activeLoans()->count() < $this->quantity;
    }
}
