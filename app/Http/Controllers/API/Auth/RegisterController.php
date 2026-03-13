<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\API\BaseApiModal;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisterController extends BaseApiModal
{
    public function __invoke(RegisterRequest $request) {
        $user=User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>$request->password,
        ]);
        // Auth::login($user);
        $token = $user->createToken('auth_token')->plainTextToken;
        return $this->sendResponse([
            'user'=>$user,
            'token'=>$token,
        ],
        'Your account has been successfully created!',
        201);
        // return redirect()->intended('/profile')->with('success','Your account has been successfully created!');
    }
}