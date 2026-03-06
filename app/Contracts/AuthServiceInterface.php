<?php

namespace App\Contracts;

interface AuthServiceInterface extends BaseServiceInterface
{
    public function register(array $data): array;
    public function login(array $credentials): ?array;
    public function logout(): void;
    public function refresh(): array;
    public function me(): array;
    public function updateProfile(array $data): array;
}
