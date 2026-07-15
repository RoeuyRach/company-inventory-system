<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceDeskTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ticket_number',
        'title',
        'category',
        'priority',
        'asset_tag',
        'description',
        'image_path',
        'status',
    ];

    // Get the user who owns the ticket
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}