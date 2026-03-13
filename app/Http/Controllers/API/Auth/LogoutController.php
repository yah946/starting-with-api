<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\API\BaseApiModal;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends BaseApiModal
{
    public function __invoke(Request $request){
        Auth::user()->currentAccessToken()->delete();
        // Auth::logout();
        // $request->session()->invalidate();
        // $request->session()->regenerateToken();
        return $this->sendResponse(message:'You Are Out');
        // return redirect('/');
    }
}
