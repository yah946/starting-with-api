<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\API\BaseApiController;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\EditProfileRequest;
use App\Models\User;
use Hash;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ProfileController extends BaseApiController
{
    public function index():JsonResponse {
        $user = User::findOrfail(auth()->id());
        return $this->sendResponse($user,'welcom back'); 
        // return view('auth.profile');
    }
    public function update(EditProfileRequest $request){
        $user = Auth::user();
        $user->update([
            'name'=>$request->name,
            'email'=>$request->email
        ]);
        return $this->sendResponse($user,'Account Updated Successflly');
        // return back()->with('success','Name and Email Has been updated!');
    }
    public function changePassword(ChangePasswordRequest $request){
        $user = Auth::user();
        if(!Hash::check($request->current_password,$user->password)){
            return $this->sendError('current password is incorrect!',[],422);
        }
        if(Hash::check($request->password,$user->password)){
            return $this->sendError('new and old password are same!',[],422);
            // return back()->with('error','invalid old password or new and old password are same!');
        }
        $user->update([
            'password'=>Hash::make($request->password)
        ]);
        return $this->sendResponse(message:'Password Has Been Changed!');
        // return back()->with('success','Password Has Been Changed!');
    }
    public function delete(){
        $user=Auth::user();
        $user->tokens()->delete();
        $user->delete();
        return $this->sendResponse(message:'account has been deleted');
    }
}
