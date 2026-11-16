<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScanFile extends Model
{
    // The scan_files table has created_at but no updated_at column.
    const UPDATED_AT = null;

    protected $fillable = [
        'scan_id',
        'original_filename',
        'storage_path',
        'file_size',
    ];

    public function scan(): BelongsTo
    {
        return $this->belongsTo(Scan::class);
    }

    public function findings(): HasMany
    {
        return $this->hasMany(Finding::class);
    }
}
