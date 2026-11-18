<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Finding extends Model
{
    // The findings table has created_at but no updated_at column.
    const UPDATED_AT = null;

    // The only values we allow, kept in one place so the whole app agrees.
    const SEVERITIES = ['high', 'medium', 'low'];
    const STATUSES = ['open', 'fixed', 'ignored'];

    protected $fillable = [
        'scan_file_id',
        'rule_id',
        'title',
        'severity',
        'line_number',
        'description',
        'recommendation',
        'status',
    ];

    public function scanFile(): BelongsTo
    {
        return $this->belongsTo(ScanFile::class);
    }

    public function history(): HasMany
    {
        return $this->hasMany(FindingHistory::class);
    }
}
