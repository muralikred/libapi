<?php

namespace App\Services;

use App\Contracts\AuthServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthService extends BaseService implements AuthServiceInterface
{
    public function register(array $data): array
    {
        $role = \App\Models\Role::where('name', $data['role'] ?? 'member')->first();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role_id' => $role?->id,
        ]);

        $token = Auth::guard('api')->login($user);

        return $this->respondWithToken($token);
    }

    public function login(array $credentials): ?array
    {
        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return null;
        }

        return $this->respondWithToken($token);
    }

    public function logout(): void
    {
        Auth::guard('api')->logout();
    }

    public function refresh(): array
    {
        return $this->respondWithToken(Auth::guard('api')->refresh());
    }

    public function me(): array
    {
        $user = Auth::guard('api')->user();
        $userData = $user->toArray();
        $userData['role'] = $user->role?->name;

        $profileImage = $user->media()->where('file_type', 'profile_image')->first();
        $userData['profile_image_url'] = $profileImage ? url(\Illuminate\Support\Facades\Storage::url($profileImage->file_path)) : null;

        return $userData;
    }

    public function updateProfile(array $data): array
    {
        $user = Auth::guard('api')->user();
        $user->update($data);

        return $this->me();
    }

    protected function respondWithToken($token): array
    {
        $user = Auth::guard('api')->user();
        $userData = $user->toArray();
        $userData['role'] = $user->role?->name;

        $profileImage = $user->media()->where('file_type', 'profile_image')->first();
        $userData['profile_image_url'] = $profileImage ? url(\Illuminate\Support\Facades\Storage::url($profileImage->file_path)) : null;

        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60,
            'user' => $userData
        ];
    }
}
