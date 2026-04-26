<?php
   
namespace App\Http\Controllers\API;
use App\Service\AuthService;
use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\JsonResponse;

class RegisterController extends BaseController
{
   protected AuthService $authService;

   public function __construct(AuthService $authService){
    $this->authService=$authService;
   }

    public function register(RegisterRequest $registerRequest): JsonResponse
    {       
     $user=$this->authService->register($registerRequest->validated());
      $success['token'] =  $user->createToken('MyApp')->plainTextToken;
      $success['name'] =  $user->name;
      $success['brith'] =  $user->brith;
      $success['profile_photo'] =  $user->profile_photo ?asset('storage/'.$user->profile_photo):null;
      $success['phone'] =  $user->phone;
      $success['status']=$user->status;
        return response()->json(['success' => true, 'data' => $success, 'message' => 'User register successfully'], 201);
         

    }
   
    public function login(LoginRequest $loginRequest): JsonResponse
    {       
         $user = $this->authService->login($loginRequest->validated());
        if(!$user){
            return response()->json(['success' => false, 'message' => 'Invalid phone or password'], 401);
        }
       /** @var \App\Models\User $user */

        $data['token'] =$user->createToken('MyApp')->plainTextToken;
        $data['name'] =  $user->name;
        return response()->json(['success' => true, 'data' => $data, 'message' => 'User logged in successfully'], 200);
    }

    public function logout(Request $request): JsonResponse
    {
      $result= $this->authService->logout($request->user());
      if(!$result){
        return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);
      }
      return response()->json(['success' => true, 'message' => 'User logged out successfully'], 200);
    }
}
