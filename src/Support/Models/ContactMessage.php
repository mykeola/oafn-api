<?php

namespace Modules\Support\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    // Explicitly define the table name just in case
    protected $table = 'contact_messages';

    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'status',
    ];
}