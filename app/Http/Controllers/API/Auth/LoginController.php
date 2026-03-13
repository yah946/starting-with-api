<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\API\BaseApiModal;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;

class LoginController extends BaseApiModal
{
    public function __invoke(LoginRequest $request) {

        if(Auth::attempt($request->only('email','password'))){
            $user=Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;
            return $this->sendResponse([
                'user'=>$user,
                'token'=>$token,
            ]);
            // return redirect()->intended('/profile')->with('success','Welcome back!');
        }
        $this->sendError('Invalid Credientials',[],401);
        // return back()->with('error','Invalid Credientials');
    }
}
