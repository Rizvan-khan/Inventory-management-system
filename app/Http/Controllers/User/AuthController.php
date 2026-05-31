<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\user\UserResource;
use App\Models\User;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{

use ApiResponseTrait;


    public function Login(LoginRequest $request)
    {

        try {



            $credential = $request->validated();
            $user = User::where('email', $credential['email'])->first();
            if (!$user || !\Hash::check($credential['password'], $user->password)) {
                // return response()->json([
                //     'status' => 'false',
                //     'message' => 'Invalid email or password credentials.',
                //     'errors' => [
                //         'email' => ['The provided credentials do not match our records.']
                //     ]
                // ], 401);

                // using trait for error response

                return $this->errorResponse('Invalid email or password credentials.', 401, [
                    'email' => ['The provided credentials do not match our records.']
                ]);        




            }
            $token = $user->createToken('auth_token')->plainTextToken;
             // 4. Combine your user resource and token data payload
            $responseData = [
                'user' => new UserResource($user),
                'authorisation' => [
                    'token' => $token,
                    'type' => 'bearer',
                ]
            ];
            return $this->successResponse($responseData, 'Login successful', 200);

            // return response()->json([
            //     'status' => 'true',
            //     'message' => 'Login successful',
            //     'access_token' => $token,
            //     'token_type' => 'Bearer',
            //     'user' => new UserResource($user)
            // ], 200);
        } catch (\Exception $e) {
            // return response()->json([
            //     'message' => 'Login failed',
            //     'error' => $e->getMessage()
            // ], 500);
            return $this->errorResponse('Login failed', 500, ['error' => $e->getMessage()]);
        }
    } 
}
