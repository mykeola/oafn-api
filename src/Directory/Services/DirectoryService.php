<?php

namespace Modules\Directory\Services;

use Modules\Directory\Models\DirectoryProfile;

class DirectoryService
{
    /**
     * Fetch all profiles with optional search/filter parameters.
     * We purposefully exclude contact info from the bulk list to force users to click into a profile.
     */
    public function getPublicDirectory(array $filters)
    {
        return DirectoryProfile::query()
            ->with('memberProfile') // Load the internal profile for the PGS status
            ->when(isset($filters['search']), function ($query) use ($filters) {
                $query->where('farm_name', 'like', '%' . $filters['search'] . '%')
                      ->orWhere('state', 'like', '%' . $filters['search'] . '%');
            })
            ->when(isset($filters['category']), function ($query) use ($filters) {
                $query->where('category', $filters['category']);
            })
            ->when(isset($filters['state']), function ($query) use ($filters) {
                $query->where('state', $filters['state']);
            })
            ->paginate(12)
            ->through(function ($profile) {
                // Hide sensitive data in the bulk list
                $profile->makeHidden(['contact_email', 'contact_phone']);
                
                // Attach the real-time PGS status for the frontend badges
                $profile->setAttribute('certification_status', $profile->memberProfile->certification_status ?? 'pending');
                
                return $profile;
            });
    }

    /**
     * Fetch a single profile and conditionally expose contact information
     * based on the user's authentication status.
     */
    public function getProfileDetails(string|int $identifier, bool $isAuthenticated): DirectoryProfile
    {
        // Eager load the member profile and the products
        $profile = DirectoryProfile::with(['memberProfile', 'products'])
            ->where(function ($query) use ($identifier) {
                if (is_numeric($identifier)) {
                    $query->where('id', $identifier);
                } else {
                    $query->where('slug', $identifier);
                }
            })->firstOrFail();

        // Attach the real-time PGS status
        $profile->setAttribute('certification_status', $profile->memberProfile->certification_status ?? 'pending');

        if (!$isAuthenticated) {
            // Strip out the contact info from the model before it reaches the controller
            $profile->makeHidden(['contact_email', 'contact_phone']);
            $profile->setAttribute('contact_hidden', true);
            $profile->setAttribute('contact_message', 'Please log in or create a free account to view contact details.');
        } else {
            $profile->setAttribute('contact_hidden', false);
        }

        return $profile;
    }
}