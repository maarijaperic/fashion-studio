<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Collection extends Model
{
    use HasFactory;

    protected $fillable = [
        'designer_id',
        'name',
        'description',
        'season',
        'year',
        'theme',
        'cover_image',
        'is_published',
        'launch_date',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'launch_date' => 'datetime',
    ];

    /**
     * Get the designer that owns the collection.
     */
    public function designer(): BelongsTo
    {
        return $this->belongsTo(Designer::class);
    }

    /**
     * Get the products for the collection.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
