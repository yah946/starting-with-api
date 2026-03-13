<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\API\BaseApiController;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;

class RegisterController extends BaseApiController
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