<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_category_id',
        'center_id',
        'item_name',
        'sku_or_tag',
        'condition',
        'status',
        'quantity'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ItemCategory::class, 'item_category_id');
    }

    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class);
    }
}