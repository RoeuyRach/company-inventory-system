<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = [
        'laptop_id',
        'maintenance_date',
        'issue',
        'action_taken',
        'cost',
        'technician',
        'status',
        'remark',
    ];

    public function laptop()
    {
        return $this->belongsTo(Laptop::class);
    }
}