<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
// use Illuminate\Database\Eloquent\Relations\HasMany; // uncomment later when needed

class Event extends Model
{
    protected $fillable = [
        'division_id', 'pic_member_id', 'name', 'description',
        'start_date', 'end_date', 'status', 'evaluation',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    const STATUSES = ['draft', 'approved', 'running', 'done', 'cancelled'];

    const TRANSITIONS = [
        'draft'     => ['approved', 'cancelled'],
        'approved'  => ['running', 'cancelled'],
        'running'   => ['done', 'cancelled'],
        'done'      => [],
        'cancelled' => [],
    ];

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function pic(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'pic_member_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'event_members')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    // public function transactions(): HasMany // dipakai Phase 4
    // {
    //     return $this->hasMany(Transaction::class);
    // }

    // public function assetLoans(): HasMany // dipakai Phase 5
    // {
    //     return $this->hasMany(AssetLoan::class);
    // }

    public function canTransitionTo(string $newStatus): bool
    {
        return in_array($newStatus, self::TRANSITIONS[$this->status] ?? []);
    }
}
