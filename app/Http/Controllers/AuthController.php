<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request) {
        if (Auth::attempt($request->only(['email', 'password']))) {
            return response()->json([
                'status' => true,
                'name' => $request->user()->name,
                'token' => $request->user()->createToken('TOKEN')->plainTextToken,
            ]);
        }
        return response()->json([
            'status' => false, 
            'message' => 'Credentials not match'
        ]);
    }
}
