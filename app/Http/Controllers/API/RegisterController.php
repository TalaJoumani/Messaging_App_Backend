<?php
   
namespace App\Http\Controllers\API;
   
use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use  App\images\ImageUpload;

class RegisterController extends BaseController
{
   protected ImageUpload $imageUpload;
   public function __construct(ImageUpload $imageUpload){
    $this->imageUpload=$imageUpload;
   }

    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'brith'=>'required|Date',
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif',
            'phone' => 'required|max:10',
            'password' => 'required|min:5',
            'status'=>'string|max:255',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }
   
        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
      
         
        if($request->hasFile('profile_photo')){
            $input['profile_photo']=$this->imageUpload->upload($request->file('profile_photo'),'users');
        }
        
        $user = User::create($input);
        $success['token'] =  $user->createToken('MyApp')->plainTextToken;
        $success['name'] =  $user->name;
        $success['brith'] =  $user->brith;
        $success['profile_photo'] =  $user->profile_photo ?asset('storage/'.$user->profile_photo):null;;
        $success['phone'] =  $user->phone;
        $success['password'] =  $user->password;
       $success['status']=$user->status;
        return $this->sendResponse($success, 'User register successfully');
    }
   
    public function login(Request $request): JsonResponse
    {
         $validator = Validator::make($request->all(), [
         'phone'=>'required',
         'password'=>'required',
         ]);

           if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());       
        }

        if(Auth::attempt(['phone' => $request->phone, 'password' => $request->password])){ 
            $user = Auth::user(); 
             /** @var \App\Models\User $user */
            $success['token'] =  $user->createToken('MyApp')->plainTextToken; 
            $success['name'] =  $user->name;
   
            return $this->sendResponse($success, 'User login successfully.');
        } 
        else{ 
            return $this->sendError('Unauthorised.', ['error'=>'Unauthorised']);
        } 
        
    }

    public function logout(Request $request): JsonResponse
    {
        $user=$request->user();
        if(!$user){
            return $this->sendError([],'not authenticated');
        }
     $user->currentAccessToken()->delete();
     return $this->sendResponse([],'logged out succes');
    }
}
