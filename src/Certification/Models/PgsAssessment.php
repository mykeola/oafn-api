<?php

namespace Modules\Certification\Models;

use Illuminate\Database\Eloquent\Model;

class PgsAssessment extends Model
{
    protected $fillable = [
        'member_id', 
        'reviewer_id',
        'product_id',
        'score',
        'status', 
        'reviewer_comments', 
        'approved_at'
    ];

    // This model tracks the actual peer-review process

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
        ];
    }
}