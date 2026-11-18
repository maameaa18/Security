<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scan extends Model
{
    // The scans table has created_at but no updated_at column,
    // so we tell Laravel not to try to write updated_at.
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'status',
        'started_at',
        'completed_at',
        'error_message',
    ];

    // Treat these columns as dates so we can call ->format() on them.
    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scanFiles()
    {
        return $this->hasMany(ScanFile::class);
    }

    // A scan has many findings "through" its files:
    // scan -> scan_files -> findings.
    public function findings()
    {
        return $this->hasManyThrough(Finding::class, ScanFile::class);
    }
}
