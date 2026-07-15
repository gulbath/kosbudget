<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\AuthRepository;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;

/**
 * Class AuthService
 *
 * Handles business logic for authentication.
 */
class AuthService
{
    public function __construct(
        protected AuthRepository $authRepository
    ) {}

    /**
     * Register a new user.
     *
     * @param array<string, mixed> $data
     * @return User
     */
    public function registerUser(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        
        $user = $this->authRepository->createUser($data);
        
        event(new Registered($user));
        
        return $user;
    }
    
    /**
     * Attempt login.
     *
     * @param array<string, mixed> $credentials
     * @param bool $remember
     * @return bool
     */
    public function login(array $credentials, bool $remember = false): bool
    {
        return Auth::attempt($credentials, $remember);
    }
    
    /**
     * Logout user.
     *
     * @return void
     */
    public function logout(): void
    {
        Auth::guard('web')->logout();
    }
}
