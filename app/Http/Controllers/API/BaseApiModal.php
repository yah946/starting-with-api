<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class BaseApiModal extends Controller
{
    public function sendResponse($result = null,$message = 'success',$code = 200):JsonResponse{
        
        $response = [
            'success' => true,
            'message'=>$message,
        ];
        if($result !== null) $response['data'] = $result;

        return response()->json($response,$code);
    }
    public function sendError($error = null,$errorMessage = [],$code = 404){
        $response = [
            'success'=>false,
            'message'=>$error,
        ];
        if(!empty($errorMessage)) $response['errors'] = $errorMessage;
        return response()->json($response,$code);
    }
    public function sendValidationError ($validator):JsonResponse{
        return $this->sendError('validation error', $validator->errors(),422);
    }
}
