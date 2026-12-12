<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NavigationMenu extends Model
{
    protected $fillable = [
        'parent_id',
        'title',
        'subtitle',
        'url',
        'blocks',
        'is_layout_locked',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'blocks' => 'array',
        'is_layout_locked' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(NavigationMenu::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(NavigationMenu::class, 'parent_id')->orderBy('sort_order')->orderBy('id');
    }
}
