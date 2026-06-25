<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Member extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'nim', 'name', 'angkatan',
        'division', 'position', 'status', 'phone', 'photo'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ponytail: omitted events() and assetLoans() relations until those modules are built.
}
