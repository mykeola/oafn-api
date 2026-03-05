<?php

namespace Modules\Auth\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Auth\Models\User;

class UserRegistered
{
    use Dispatchable, SerializesModels;

    public User $user;
    public array $profileData;
    public string $provider;

    public function __construct(User $user, array $profileData = [], string $provider = 'email')
    {
        $this->user = $user;
        $this->profileData = $profileData;
        $this->provider = $provider;
    }
}