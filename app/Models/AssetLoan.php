<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetLoan extends Model
{
    protected $fillable = [
        'asset_id', 'member_id', 'event_id',
        'borrowed_at', 'due_date', 'returned_at', 'notes',
    ];

    protected $casts = [
        'borrowed_at'  => 'date',
        'due_date'     => 'date',
        'returned_at'  => 'date',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function scopeActive($query)
    {
        return $query->whereNull('returned_at');
    }

    public function scopeOverdue($query)
    {
        return $query->whereNull('returned_at')
                     ->whereDate('due_date', '<', today());
    }

    public function isOverdue(): bool
    {
        return is_null($this->returned_at) && $this->due_date->isPast();
    }
}
