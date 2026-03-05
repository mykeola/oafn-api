<?php

namespace Modules\Certification\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Certification\Models\PgsAssessment;

class CertificationApproved
{
    use Dispatchable, SerializesModels;

    public $assessment;

    public function __construct(PgsAssessment $assessment)
    {
        $this->assessment = $assessment;
    }
}