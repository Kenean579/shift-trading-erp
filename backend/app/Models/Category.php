<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get children via closure table.
     */
    public function children(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_closure', 'ancestor_id', 'descendant_id')
            ->withPivot('depth');
    }

    /**
     * Get parents via closure table.
     */
    public function parents(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_closure', 'descendant_id', 'ancestor_id')
            ->withPivot('depth');
    }

    public function attributeDefinitions(): HasMany
    {
        return $this->hasMany(AttributeDefinition::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_categories');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
