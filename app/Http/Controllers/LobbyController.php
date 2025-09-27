<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LobbyController extends Controller
{
    public function index(Request $request)
    {
        $data = Auth::user();
        $role = $data->role;

        // This route is protected by 'auth:sanctum' middleware,
        // so only authenticated users reach here.

        // Return data or message for authenticated users.
        return response()->json(['message' => 'authenticated','role'=>$role]);
    }
}
