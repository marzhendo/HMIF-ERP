<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;

    protected $fillable = ['division_id', 'member_id', 'title'];

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
