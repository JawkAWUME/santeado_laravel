<?php

namespace App\Repositories;

use App\Models\User;
use App\Enums\RoleUser;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserRepository
{
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function findByTelephone(string $telephone): ?User
    {
        return User::where('numero_telephone', $telephone)->first();
    }

    public function countByRoleAndYear(RoleUser $role, int $year): int
    {
        return User::where('role', $role)
            ->whereYear('created_at', $year)
            ->count();
    }

    public function findBySearchTerm(string $search, int $perPage = 15): LengthAwarePaginator
    {
        return User::where('nom', 'LIKE', "%{$search}%" )
            ->orWhere('prenom', 'LIKE', "%{$search}%" )
            ->orWhere('email', 'LIKE', "%{$search}%" )
            ->paginate($perPage);
    }
}