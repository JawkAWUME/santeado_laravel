<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Api\AuthenticationController;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Enums\RoleUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthWebController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.login');
    }

       public function login(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'email'    => 'required|email',
                'password' => 'required|string',
            ]);

            if ($validator->fails()) {
                // Si requête AJAX, retourner du JSON
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $validator->errors()->first()
                    ], 422);
                }
                return back()->withErrors($validator)->withInput();
            }

            $user = User::where('email', $request->email)->first();

            if (!$user || !\Hash::check($request->password, $user->mot_de_passe)) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Email ou mot de passe incorrect.'
                    ], 401);
                }
                return back()->withErrors(['email' => 'Email ou mot de passe incorrect.'])->withInput($request->only('email'));
            }

            if (!$user->enabled) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Votre compte est désactivé. Contactez l\'administrateur.'
                    ], 403);
                }
                return back()->withErrors(['email' => 'Votre compte est désactivé.'])->withInput();
            }

            Auth::login($user, $request->boolean('remember'));
            $token = $user->createToken('auth_token')->plainTextToken;
            session(['sanctum_token' => $token]);

            $redirect = $this->getRedirectRouteForUser($user);

            if ($request->ajax()) {
                return response()->json([
                    'success'  => true,
                    'redirect' => $redirect
                ]);
            }

            return redirect($redirect);
            }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|string|min:6',
            'role'       => 'required|in:PATIENT,PRO_SANTE,ADMIN',
            'nom'        => 'required|string',
            'prenom'     => 'required|string',
            'sexe'       => 'required|in:M,F',
            'adresse'    => 'required|string',
            'telephone'  => 'required|string|max:20',
            // Patient
            'lieuNaissance'      => 'sometimes|string',
            'dateNaissance'      => 'sometimes|date',
            'situationFamiliale' => 'sometimes|string',
            // Pro Santé
            'specialite'  => 'sometimes|string',
            'description' => 'sometimes|string',
            'tarif'       => 'sometimes|numeric',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $apiCtrl = new AuthenticationController();
        $apiRequest = Request::create('/api/auth/register', 'POST', [
            'email'             => $request->email,
            'password'          => $request->password,
            'role'              => $request->role,
            'nom'               => $request->nom,
            'prenom'            => $request->prenom,
            'sexe'              => $request->sexe,
            'adresse'           => $request->adresse,
            'numero_telephone'  => $request->telephone, // champ corrigé
            // Patient
            'lieu_naissance'     => $request->lieuNaissance,
            'date_naissance'     => $request->dateNaissance,
            'situation_familiale'=> $request->situationFamiliale,
            // Pro Santé
            'specialite'        => $request->specialite,
            'description'       => $request->description,
            'tarif'             => $request->tarif,
            'latitude'          => $request->latitude ?? 0,
            'longitude'         => $request->longitude ?? 0,
        ]);

        $response = $apiCtrl->register($apiRequest);
        $data = $response->getData(true);

        if (!isset($data['token'])) {
            $message = $data['message'] ?? 'Erreur lors de l\'inscription.';
            return back()->withErrors(['email' => $message])->withInput();
        }

        Auth::loginUsingId($data['user']['id']);
        session(['sanctum_token' => $data['token']]);

        $user = User::find($data['user']['id']);
        return redirect($this->getRedirectRouteForUser($user));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function getRedirectRouteForUser(User $user): string
    {
         $role = $user->role instanceof RoleUser 
        ? $user->role->value 
        : $user->role;
        return match($role) {
            'ADMIN'   => route('admin.dashboard'),
            'PATIENT' => route('home'),
            default   => route('tournee'), // PRO_SANTE, etc.
        };
    }
}