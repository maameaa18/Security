<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Finding extends Model
{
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
