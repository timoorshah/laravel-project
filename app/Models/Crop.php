<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Crop extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'season',
        'description',
    ];

    // Many-to-Many
    public function farmers(): BelongsToMany
    {
        return $this->belongsToMany(Farmer::class)
                    ->withTimestamps();
    }
}