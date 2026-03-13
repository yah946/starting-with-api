<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\API\BaseApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends BaseApiController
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
