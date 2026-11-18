<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class FindingHistory extends Model
{
    protected $table = 'finding_history';

    // The finding_history table has created_at but no updated_at column.
    const UPDATED_AT = null;

    protected $fillable = [
        'finding_id',
        'user_id',
        'old_status',
        'new_status',
    ];

    public function finding(): BelongsTo
    {
        return $this->belongsTo(Finding::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
