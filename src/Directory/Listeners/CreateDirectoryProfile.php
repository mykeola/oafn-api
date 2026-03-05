<?php

namespace Modules\Directory\Listeners;

use Modules\Auth\Events\UserRegistered;
use Modules\Directory\Models\DirectoryProfile;

class CreateDirectoryProfile
{
    public function handle(UserRegistered $event): void
    {
        $user = $event->user;
        $data = $event->profileData;

        // Guests (Market Actors) don't sell products, so they don't need a public directory page
        if ($user->role !== 'guest') {
            DirectoryProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'farm_name'     => $data['farm_name'] ?? $user->name . ' Farms',
                    'category'      => $user->role ?? 'farmer',
                    'state'         => $data['state'] ?? 'FCT Abuja',
                    'bio'           => $data['bio'] ?? null,
                    'contact_email' => $data['contact_email'] ?? $user->email,
                    'contact_phone' => $data['contact_phone'] ?? null,
                ]
            );
        }
    }
}