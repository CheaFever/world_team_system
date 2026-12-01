<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';
    protected $primaryKey = 'event_ID';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'type_of_event',
        'start_time',
        'end_time',
        'event_date',
        'description',
        'created_by',
        'image',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
        'event_date' => 'date',
    ];

    public function getRouteKeyName()
    {
        return 'event_ID';
    }

    public function creator(): BelongsTo
    {
        // ⚠️ ដូរពី User::class មកជា Admin::class វិញ ដើម្បីឱ្យវាស្គាល់តារាង admins របស់ Admin Guard
        return $this->belongsTo(Admin::class, 'created_by');
    }
}