<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FragranceNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
    ];

    public function scopeTopNotes($query)
    {
        return $query->where('type', 'top');
    }

    public function scopeHeartNotes($query)
    {
        return $query->where('type', 'heart');
    }

    public function scopeBaseNotes($query)
    {
        return $query->where('type', 'base');
    }
}
