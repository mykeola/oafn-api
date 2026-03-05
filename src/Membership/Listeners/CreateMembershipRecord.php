<?php

namespace Modules\Membership\Listeners;

use Modules\Auth\Events\UserRegistered;
use Modules\Membership\Models\MemberProfile;

class CreateMembershipRecord
{
    public function handle(UserRegistered $event): void
    {
        $user = $event->user;
        $data = $event->profileData; // Grab the form data from the event

        // Create the internal administrative record using real form data
        MemberProfile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'organization_name'    => $data['farm_name'] ?? $user->name . ' Organic Farm',
                'role'                 => $user->role ?? 'farmer', 
                'state'                => $data['state'] ?? 'FCT Abuja',
                'lga'                  => $data['lga'] ?? 'Central',
                'bio'                  => $data['bio'] ?? null,
                'certification_status' => 'pending',
            ]
        );
    }
}