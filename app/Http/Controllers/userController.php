<?php

namespace App\Http\Controllers;
use App\Service\UseService;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\Request;
use App\Models\User;



class userController extends Controller
{

 protected UseService $useService;
   public function __construct(UseService $useService){
    $this->useService=$useService;
   }

   
    public function index()
    {
      $users=User::all();
      return response()->json([
        'count'=>$users->count(),
        'data'=>$users,
      ]);

    }

  
    /**
     * Display the specified profile or my profile.
     */
    public function show(Request $request,$id=null)
    {
        if(!$id){
            $user=$request->user();
        }else{
            $user=User::find($id);
        }

        if(!$user){
            return response()->json([
                'message'=>'user not found'
            ],404);
        }

        return response()->json([
            'data'=>$user,
        ]);
    }


    /**
     * Update the profile.
     */
    public function update(UpdateProfileRequest $updateProfileRequest)
    {
        $user=$this->useService->updateProfile($updateProfileRequest->user(),$updateProfileRequest->validated());
        return response()->json([
            'message'=>'your account update',
            'data'=>$user,
        ],200);
        
    }

    /**
     * Remove the profile.
     */
    public function destroy()
    {
        /** @var \App\Models\User $user */
        $user=$this->useService->deleteProfile(auth('sanctum')->user());
        return response()->json([
            'message'=>'your account deleted',
        ]);

    }
}
