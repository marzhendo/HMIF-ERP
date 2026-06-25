<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    use HasFactory;

    protected $fillable = ['period_id', 'name', 'description'];

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function positions()
    {
        return $this->hasMany(Position::class);
    }
}
