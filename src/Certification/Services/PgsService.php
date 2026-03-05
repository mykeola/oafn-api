<?php

namespace Modules\Certification\Services;

use Modules\Certification\Models\PgsAssessment;
use Modules\Certification\Events\CertificationApproved;

class PgsService
{
    public function submitAssessment(array $data, int $reviewerId): PgsAssessment
    {
        $isApproved = $data['status'] === 'approved';

        $assessment = PgsAssessment::create([
            'member_id'         => $data['member_id'],
            'reviewer_id'       => $reviewerId,
            'product_id'        => $data['product_id'],
            'score'             => $data['score'],
            'status'            => $data['status'],
            'reviewer_comments' => $data['reviewer_comments'],
            'approved_at'       => $isApproved ? now() : null,
        ]);

        // EDA: If the reviewer approved the farm, trigger the network update
        if ($isApproved) {
            event(new CertificationApproved($assessment));
        }

        return $assessment;
    }
}