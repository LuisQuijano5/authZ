<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function redirect($provider)
    {
        $scopes = [
            'discord' => ['identify', 'email'],
            'spotify' => ['user-read-email', 'user-read-private'],
        ];

        $currentScopes = $scopes[$provider] ?? [];

        return Socialite::driver($provider)
            ->scopes($currentScopes)
            ->redirect();
    }

    public function callback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();

            if (!$socialUser->getEmail()) {
                return redirect('/')->with('error', "El proveedor $provider no devolvió un email. Revisa los permisos.");
            }

            $user = User::updateOrCreate([
                'email' => $socialUser->getEmail(),
            ], [
                'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                'external_id' => $socialUser->getId(),
                'external_auth' => $provider,
                'password' => bcrypt(str()->random(16)), 
            ]);

            Auth::login($user);
            return redirect('/dashboard');

        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Error al autenticar: ' . $e->getMessage());
        }
    }
}