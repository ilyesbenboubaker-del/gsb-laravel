<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Visiteur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $login = $request->input('login');
        $pwd = $request->input('pwd');

        $visiteur = Visiteur::query()
            ->where('login_visiteur', '=', $login)
            ->first();

        if ($visiteur && Hash::check($pwd, $visiteur->pwd_visiteur)) {
            $token = Str::random(60);
            $visiteur->api_token = $token;
            $visiteur->save();

            return response()->json([
                'success' => true,
                'token' => $token,
                'user' => [
                    'id_visiteur' => $visiteur->id_visiteur,
                    'login' => $visiteur->login_visiteur,
                    'nom' => $visiteur->nom_visiteur,
                    'prenom' => $visiteur->prenom_visiteur,
                    'type' => $visiteur->type_visiteur
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Identifiant ou mot de passe incorrect'
        ], 401);
    }

    public function logout(Request $request)
    {
        $token = $request->bearerToken();
        if ($token) {
            Visiteur::query()
                ->where('api_token', '=', $token)
                ->update(['api_token' => null]);
        }
        return response()->json(['success' => true]);
    }

    public static function checkToken(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return null;
        }
        return Visiteur::query()
            ->where('api_token', '=', $token)
            ->first();
    }
}
