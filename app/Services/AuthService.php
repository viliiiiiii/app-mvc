<?php

namespace App\Services;

class AuthService
{
    public function currentUser(): ?array
    {
        return current_user();
    }

    public function requireLogin(): void
    {
        require_login();
    }

    public function can(string $ability): bool
    {
        return can($ability);
    }

    public function attempt(string $email, string $password): bool
    {
        return attempt_login($email, $password);
    }

    public function logout(): void
    {
        auth_logout();
    }
}
