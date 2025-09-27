<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class Registeruserdata extends Controller
{
       public function userdata (Request $request) {
               $data = Auth::user();
            return   response()->json([
                'userdata' => $data
            ]);
       }
}

