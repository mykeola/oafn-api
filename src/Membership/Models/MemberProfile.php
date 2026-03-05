<?php

namespace Modules\Membership\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Auth\Models\User;

class MemberProfile extends Model
{
    // These match the columns from your migration exactly
    protected $fillable = [
        'user_id',
        'organization_name',
        'role',
        'state',
        'lga',
        'bio',
        'certification_status',
        'pgs_group_name',
        'certified_at',
    ];

    // Ensure certified_at is treated as a Carbon datetime object
    protected function casts(): array
    {
        return [
            'certified_at' => 'datetime',
        ];
    }

    // A membership profile belongs to one core authenticated user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}