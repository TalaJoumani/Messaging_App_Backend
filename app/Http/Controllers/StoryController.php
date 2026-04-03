<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Story;
use App\Models\Reactions;
use  App\images\ImageUpload;



class StoryController extends Controller
{
    protected ImageUpload $imageUpload;
   public function __construct(ImageUpload $imageUpload){
    $this->imageUpload=$imageUpload;
   }

    //add story
    public function addStory(Request $request){
        $request->validate([
            'photo'=>'required|image|mimes:jpeg,png,jpg,gif',
        ]);
          
        if($request->hasFile('photo')){
            $input['photo']=$this->imageUpload->upload($request->file('photo'),'stories');
        }
        
        $story=Story::create([
            'user_id'=>auth('sanctum')->id(),
            'photo'=>$request->profile_photo ?asset('storage/'.$request->photo):null,
            'visibility'=>true,
            'published_at'=>Carbon::now(),
        ]);
        return response()->json([
            'message'=>'story uploaded',
            'story'=>$story,
        ],201);
    }

    //show stories before 24h
    public function getStory(){
        $timeLimit=Carbon::now()->subHours(24);
        $stories=Story::where('visibility',true)->where('published_at','>=',$timeLimit)->with(['user:id,name,profile_photo','reactions.user:id,name'])->latest()->get();
        return response()->json([
            'data'=>$stories,
        ]);
    }
    
    
    //delete story
    public function hideStory(Request $request){
        $userId=auth('sanctum')->id();
        $story=Story::where('id',$request->id)->where('user_id',$userId)->first();
        if(!$story){
            return response()->json([
                'message'=>'story not found',
            ],404);
        }
        $story->update(['visibility'=>false]);
        return response()->json([
            'message'=>'story hidden',
        ]);
    }
}
