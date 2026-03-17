<?php

namespace App\Repositories;

use App\Models\Admin;
use App\Models\User;
use App\Enums\RoleUser;
use Illuminate\Support\Carbon;

class AdminRepository
{
    public function findByEmail(string $email): ?Admin
    {
        return Admin::whereHas('user', function($query) use ($email) {
            $query->where('email', $email);
        })->first();
    }

    public function existsByEmail(string $email): bool
    {
        return Admin::whereHas('user', function($query) use ($email) {
            $query->where('email', $email);
        })->exists();
    }

    public function findByRole(RoleUser $role)
    {
        return Admin::whereHas('user', function($query) use ($role) {
            $query->where('role', $role);
        })->get();
    }

    public function countByRole(RoleUser $role): int
    {
        return Admin::whereHas('user', function($query) use ($role) {
            $query->where('role', $role);
        })->count();
    }

    public function countByEnabled(bool $enabled): int
    {
        return Admin::whereHas('user', function($query) use ($enabled) {
            $query->where('enabled', $enabled);
        })->count();
    }

    public function findByDepartement(string $departement)
    {
        return Admin::where('departement', $departement)->get();
    }

    public function findSuperAdmins()
    {
        return Admin::where('est_super_admin', true)->get();
    }

    public function findBySearchTerm(string $searchTerm)
    {
        return Admin::whereHas('user', function($query) use ($searchTerm) {
            $query->where('nom', 'LIKE', "%{$searchTerm}%")
                ->orWhere('prenom', 'LIKE', "%{$searchTerm}%")
                ->orWhere('email', 'LIKE', "%{$searchTerm}%");
        })->get();
    }

    public function countByYear(int $year): int
    {
        return Admin::whereHas('user', function($query) use ($year) {
            $query->whereYear('created_at', $year);
        })->count();
    }
}