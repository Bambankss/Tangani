<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function update(User $user, Review $review): bool
    {
        return $user->isCustomer() && $user->isActive() && $review->user_id === $user->id;
    }

    public function delete(User $user, Review $review): bool
    {
        return $user->isCustomer() && $user->isActive() && $review->user_id === $user->id;
    }

    public function report(User $user, Review $review): bool
    {
        return $user->isActive()
            && in_array($user->role, [User::ROLE_CUSTOMER, User::ROLE_TECHNICIAN], true)
            && $review->isVisible()
            && $review->user_id !== $user->id;
    }
}
