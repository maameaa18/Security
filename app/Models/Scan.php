<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scan extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'started_at',
        'completed_at',
        'error_message',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scanFiles()
{
    return $this->hasMany(ScanFile::class);
}
}