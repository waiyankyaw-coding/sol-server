<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request) {

        $request -> validate([
            'email' => "required",
            'password' => 'required',
        ]);
        $request->authenticate();
        $request->session()->regenerate();
        return response()->json([
            'success' => true,
            'message' => 'login attempt is true',
            'user' => auth()->user(),
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return response()->json([
                        'success' => true,
                       'message' => 'logout attempt is true',
                       'action'  => 'logout',
        ]);
    }
}
