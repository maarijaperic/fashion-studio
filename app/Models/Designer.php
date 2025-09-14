<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Designer extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'email',
        'bio',
        'specialty',
        'website',
        'instagram',
        'profile_image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the collections for the designer.
     */
    public function collections(): HasMany
    {
        return $this->hasMany(Collection::class);
    }

    /**
     * Get all products through collections.
     */
    public function products()
    {
        return $this->hasManyThrough(Product::class, Collection::class);
    }
}
