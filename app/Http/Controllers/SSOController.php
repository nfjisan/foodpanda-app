<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SSOController extends Controller
{
    public function login(Request $request)
    {
        if (!$request->token) {
            return redirect()->route('login');
        }

        $response = Http::withToken($request->token)
            ->get(config('services.auth_server.url') . '/api/user');

        if ($response->failed()) {
            return redirect()->route('login')
                ->with('error', 'Invalid or expired token');
        }

        $data = $response->json();

        $user = User::updateOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'],
                'password' => bcrypt(Str::random(16))
            ]
        );

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
