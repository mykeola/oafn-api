<?php

namespace Modules\Directory\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Auth\Models\User;
use Illuminate\Support\Str;

class DirectoryProfile extends Model
{
    protected $fillable = [
        'user_id',
        'farm_name',
        'slug',
        'category',
        'state',
        'bio',
        'contact_email',
        'contact_phone',
        'certification_status',
    ];

    // Automatically generate slug when creating a profile
    protected static function booted()
    {
        static::creating(function ($profile) {
            if (empty($profile->slug)) {
                $profile->slug = Str::slug($profile->farm_name) . '-' . uniqid();
            }
        });
    }

    // Define the relationship to the Auth module's User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function memberProfile()
    {
        // Both tables share the same user_id, so we can link them easily
        return $this->hasOne(\Modules\Membership\Models\MemberProfile::class, 'user_id', 'user_id');
    }

    // NEW: Define the relationship to the farmer's products
    public function products()
    {
        return $this->hasMany(\Modules\Products\Models\Product::class, 'directory_profile_id');
    }
}