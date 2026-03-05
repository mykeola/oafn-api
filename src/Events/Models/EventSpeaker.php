<?php

namespace Modules\Events\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventSpeaker extends Model
{
    protected $fillable = [
        'event_id',
        'name',
        'role',
        'short_description',
        'image_url',
        'social_links',
    ];

    // Tell Laravel to automatically cast the JSON column to a PHP Array
    protected $casts = [
        'social_links' => 'array',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}