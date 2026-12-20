<?php

namespace App\Policies;

use App\Models\ProviderService;
use App\Models\User;

class ProviderServicePolicy
{
    public function manage(User $user, ProviderService $service): bool
    {
        return $user->isAdmin()
            || ($user->isTechnician() && $service->provider && $service->provider->user_id === $user->id);
    }
}
