<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface AuthRepositoryInterface
{
    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?User;

    /**
     * Verify user password
     */
    public function verifyPassword(User $user, string $password): bool;

    /**
     * Create authentication token for user
     */
    public function createToken(User $user, string $tokenName): string;

    /**
     * Revoke current access token
     */
    public function revokeCurrentToken(User $user): bool;
}
