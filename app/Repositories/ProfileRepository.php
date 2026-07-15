<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;

/**
 * Class ProfileRepository
 *
 * Handles database operations for user profile.
 */
class ProfileRepository
{
    /**
     * Update user details.
     *
     * @param User $user
     * @param array<string, mixed> $data
     * @return bool
     */
    public function updateUser(User $user, array $data): bool
    {
        return $user->update($data);
    }
}
