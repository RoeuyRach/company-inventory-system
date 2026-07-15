<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laptop extends Model
{
    use HasFactory;

    protected $fillable = [
        'tag_number',
        'brand',
        'model',
        'condition',
        'status',
        'center_id',
        'rlc',
        'remark',
    ];
    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class);
    }
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }
}
