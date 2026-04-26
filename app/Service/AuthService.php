<?php
namespace App\Service;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use  App\images\ImageUpload;

class AuthService 
{
   protected ImageUpload $imageUpload;
   public function __construct(ImageUpload $imageUpload){
    $this->imageUpload=$imageUpload;
   }

    public function register(array $data)
    {
       $data['password'] = Hash::make($data['password']);

   if(isset($data['profile_photo'])){
    $data['profile_photo']=$this->imageUpload->upload($data['profile_photo'],'users');
   }
        $user = User::create($data);
       return $user;
    }
   
    public function login(array $data)
    {
        if(Auth::attempt(['phone' => $data['phone'], 'password' => $data['password']])){ 
          return Auth::user();
        } 
        else{ 
            return null;
        } 
        
    }

    public function logout($user)
    {
        if(!$user){
            return false;
        }
     $user->currentAccessToken()->delete();
     return true;
    
    }
}