<?php

namespace App\Http\Controllers\Auth;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;


class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {

        $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'email' => 'required|unique:users,email',
            'phone' => 'required | numeric',
            'password' => 'required | min:6|max:12',
            'confirmPassword' => 'required| same:password'
        ]);

      $user = User::create([
                    'name' => $request->username,
                    'email' => $request->email,
                     'phone' => $request->phone,
                     'password' => Hash::make($request->password),
                     'email_verified_at' => Carbon::now(),
                     'account_id' => 'SOL-'.strtoupper(Str::random(10)),
      ]);

        event(new Registered($user));

        Auth::login($user);

        return response()->json([
         'success' => true,
          'message' => 'authenticated',

            ]);
    }
}
