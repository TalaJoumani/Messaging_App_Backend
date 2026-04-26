<?php
namespace App\Service;
use App\Models\User;
use  App\images\ImageUpload;

class UseService 
{
   protected ImageUpload $imageUpload;
   public function __construct(ImageUpload $imageUpload){
    $this->imageUpload=$imageUpload;
   }

    public function updateProfile(User $user, array $data)
    {
        if(isset($data['name'])){
            $user->name = $data['name'];
        }
        if(isset($data['brith'])){
            $user->brith = $data['brith'];
        }
        if(isset($data['status'])){
            $user->status = $data['status'];
        }
        if(isset($data['profile_photo'])){
            if($user->profile_photo){
                $this->imageUpload->delete($user->profile_photo);
            }
            $data['profile_photo']=$this->imageUpload->upload($data['profile_photo'],'users');
        }
        $user->update();
        return $user;
    }

    public function deleteProfile(User $user)
    {
       
        $user->tokens()->delete();
        return $user->delete();
    }
}