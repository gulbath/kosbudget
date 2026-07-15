<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;

/**
 * Class AuthRepository
 *
 * Handles database operations for authentication.
 */
class AuthRepository
{
    /**
     * Create a new user.
     *
     * @param array<string, mixed> $data
     * @return User
     */
    public function createUser(array $data): User
    {
        return User::create($data);
    }

    /**
     * Find a user by email.
     *
     * @param string $email
     * @return User|null
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }
}
