<?php

namespace Modules\Products\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Modules\Directory\Models\DirectoryProfile;

class Product extends Model
{
    protected $fillable = [
        'directory_profile_id',
        'name',
        'slug',
        'category',
        'description',
        'qr_short_url',
        'qr_image_svg',
        'status'
    ];

    protected static function booted()
    {
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name) . '-' . uniqid();
            }
        });
    }

    // Relationship to the farmer/processor in the Directory Module
    public function directoryProfile()
    {
        return $this->belongsTo(DirectoryProfile::class);
    }

    public function pgsAssessments()
    {
        return $this->hasMany(\Modules\Certification\Models\PgsAssessment::class);
    }
}