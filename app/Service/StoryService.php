<?php
namespace App\Service; 
use Carbon\Carbon;
use App\Models\Story;
use  App\images\ImageUpload;

class StoryService{

   protected ImageUpload $imageUpload;
   public function __construct(ImageUpload $imageUpload){
    $this->imageUpload=$imageUpload;
   }

 //add story
    public function addStory($photo,$userId){
        if($photo){
            $path=$this->imageUpload->upload($photo,'stories');
        }
        
        $story=Story::create([
            'user_id'=>auth('sanctum')->id(),
            'photo'=>isset($path) ?asset('storage/'.$path):null,
            'visibility'=>true,
            'published_at'=>Carbon::now(),
        ]);
        return response()->json([
            'message'=>'story uploaded',
            'story'=>$story,
        ],201);
    }

     public function getStory(){
        $timeLimit=Carbon::now()->subHours(24);
        $stories=Story::where('visibility',true)->where('published_at','>=',$timeLimit)->with(['user:id,name,profile_photo','reactions.user:id,name'])->latest()->get();
        return response()->json([
            'data'=>$stories,
        ]);
    }
    
     //delete story
    public function hideStory($storyId,$userId){
        $story=Story::where('id',$storyId)->where('user_id',$userId)->first();
        if(!$story){
            return response()->json([
                'message'=>'story not found or unauthorized',
            ],404);
        }
        $story->update(['visibility'=>false]);
        return response()->json([
            'message'=>'story hidden',
        ]);
    }
}