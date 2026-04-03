<?php

namespace App\Http\Controllers;

use App\Models\c;
use Illuminate\Http\Request;
use App\Models\User;
use  App\images\ImageUpload;



class userController extends Controller
{

 protected ImageUpload $imageUpload;
   public function __construct(ImageUpload $imageUpload){
    $this->imageUpload=$imageUpload;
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
    public function update(Request $request)
    {
        $user=$request->user();
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'brith'=>'sometimes|Date',
            'profile_photo' => 'sometimes|image|mimes:jpeg,png,jpg,gif',
            'status'=>'sometimes|string|max:255',
        ]);

        if($request->hasFile('profile_photo')){
            if($user->profile_photo){
                $this->imageUpload->delete($user->profile_photo);//حذف الصورة القديمة من الداتابيز
            }
            $path=$this->imageUpload->upload($request->file('profile_photo'),'users');
            $user->profile_photo=$path;
            $user->save();
        }

        $user->update($request->only('name','status','brith'));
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
        $user=auth('sanctum')->user();
        $user->tokens()->delete();
        $user->delete();
        return response()->json([
            'message'=>'your account deleted',
        ]);

    }
}
