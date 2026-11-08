<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
     protected $fillable = [
        'user_id',
        'alert_type',
        'severity',
        'message',
        'ip_address',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
   
    
}
