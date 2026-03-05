<?php

namespace Modules\Membership\Listeners;

use Modules\Certification\Events\CertificationApproved;
use Modules\Membership\Models\MemberProfile;

class UpdateDirectoryStatus
{
    public function handle(CertificationApproved $event)
    {
        $memberId = $event->assessment->member_id;
        
        // Update the public profile to "PGS Certified" [cite: 57, 162]
        MemberProfile::where('id', $memberId)->update([
            'certification_status' => 'pgs_certified',
            'certified_at' => now(),
        ]);
    }
}