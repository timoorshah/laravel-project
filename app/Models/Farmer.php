<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Farmer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'user_id',
    ];

    // One-to-Many
    public function fields(): HasMany
    {
        return $this->hasMany(Field::class);
    }

    // One-to-One
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Many-to-Many
    public function crops(): BelongsToMany
    {
        return $this->belongsToMany(Crop::class)
                    ->withTimestamps();
    }
}