<?php // app/Http/Controllers/Api/AdminController.php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Enums\RoleUser;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    /**
     * GET /api/admin/users
     * Retourne tous les utilisateurs avec pagination.
     * Répond exactement à l'interface PaginatedResponse d'Angular.
     */
    public function getAllUsers(Request $request): JsonResponse
    {
        $page = $request->integer('page', 0); // Angular envoie page 0-based
        $size = $request->integer('size', 10);
        $search = $request->string('search');

        $query = User::select(['id', 'nom', 'prenom', 'email', 'role', 'enabled', 'adresse', 'numero_telephone', 'created_at']);
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%".$search."%")
                  ->orWhere('prenom', 'like', "%".$search."%")
                  ->orWhere('email', 'like', "%".$search."%");
            }, );
        }

        // Paginate avec Eloquent (0-based → 1-based pour Laravel)
        $results = $query->paginate($size, ['*'], 'page', $page + 1);

        // Mapper vers le format attendu par Angular (camelCase)
        return response()->json([
            'content' => $results->getCollection()->map(fn($user) => [
                'id' => $user->id,
                'nom' => $user->nom,
                'prenom' => $user->prenom,
                'email' => $user->email,
                'role' => $user->role,
                'enabled' => $user->enabled,
                'coordonnees' => [
                    'adresse' => $user->adresse,
                    'numeroTelephone' => $user->numero_telephone, // camelCase pour Angular
                    'email' => $user->email,
                ],
                'dateCreation' => $user->created_at?->toISOString(), // camelCase
            ]),
            'totalItems' => $results->total(),
            'size' => $results->perPage(),
            'totalPages' => $results->lastPage(),
            'currentPage' => $results->currentPage() - 1, // Reconvertir en 0-based
        ]);
    }

    /** POST /api/admin/users — Créer un utilisateur (tous rôles) */
    public function createUser(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:PATIENT,PRO_SANTE,ADMIN',
            'sexe' => 'required|in:M,F',
            'telephone' => 'nullable|string',
            'adresse' => 'nullable|string',
        ]);

        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
            'role' => RoleUser::from($validated['role']),
            'sexe' => $validated['sexe'],
            'numero_telephone' => $validated['telephone'] ?? null,
            'adresse' => $validated['adresse'] ?? null,
            'mot_de_passe' => Hash::make('Password@123'), // Mot de passe temporaire
            'enabled' => true,
        ]);

        return response()->json(['success' => true, 'message' => 'Utilisateur créé', 'data' => $user], 201);
    }

    /** PUT /api/admin/users/{id}/status — Activer/désactiver */
    public function toggleStatus(Request $request, int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $user->update(['enabled' => $request->boolean('enabled')]);
        return response()->json(['success' => true, 'data' => $user]);
    }

    /** PUT /api/admin/users/{id}/role — Changer le rôle */
    public function updateRole(Request $request, int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $request->validate(['role' => 'required|in:PATIENT,PRO_SANTE,ADMIN']);
        $user->update(['role' => RoleUser::from($request->role)]);
        return response()->json(['success' => true, 'data' => $user]);
    }

    /** DELETE /api/admin/users/{id} */
    public function deleteUser(int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $user->delete(); // Soft delete si configuré sur le modèle User
        return response()->json(['success' => true, 'message' => 'Utilisateur supprimé']);
    }

    /** GET /api/admin/stats — Statistiques globales pour Angular */
    public function getUserStats(): JsonResponse
    {
        return response()->json([
            'totalUsers' => User::count(),
            'patients' => User::where('role', 'PATIENT')->count(),
            'pros' => User::where('role', 'PRO_SANTE')->count(),
            'admins' => User::where('role', 'ADMIN')->count(),
            'activeUsers' => User::where('enabled', true)->count(),
        ]);
    }
}