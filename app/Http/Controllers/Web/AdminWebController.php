<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminWebController extends Controller
{
    // Équivalent AdminDashboardComponent + ses méthodes
    public function dashboard(Request $request)
    {
        $apiCtrl = new AdminController();

        // 1. Statistiques (équivalent getStats() Angular)
        $statsResponse = $apiCtrl->getUserStats();
        $stats = $statsResponse->getData(true);

        // 2. Liste paginée des utilisateurs
        // Angular envoie page=0 (0-based), on convertit
        $page = max(0, (int) $request->get('page', 0));
        $search = $request->get('q', '');

        $usersRequest = Request::create('/api/admin/users', 'GET', [
            'page'   => $page,
            'size'   => 10,
            'search' => $search,
        ]);
        $usersRequest->setUserResolver(fn() => $request->user());
        $usersResponse = $apiCtrl->getAllUsers($usersRequest);
        $users = $usersResponse->getData(true);

        return view('admin.dashboard', [
            'stats'  => $stats,
            'users'  => $users,
            'search' => $search,
            'page'   => $page,
        ]);
    }
}