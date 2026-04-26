<?php
namespace App\Service;
use App\Models\Message;
use App\Models\Reactions;
use App\Models\Story;
class ReactionService{
     //add reaction
    public function addRec(array $data){
       
        $userId=auth('sanctum')->id();
        $modelType=$data['model']==='message'?Message::class:Story::class;
        if($data['model']==='story'){
            $storyExists=Story::where('id',$data['id'])->where('visibility',true)->exists();
            if(!$storyExists){
                return response()->json([
                    'message'=>'story not found',
                ],404);
            }
        }
        $reaction=Reactions::where([
            'user_id'=>$userId,
            'reactionable_id'=>$data['id'],
            'reactionable_type'=>$modelType,
        ])->first();

        if($reaction){
            if($reaction->type===$data['type']){
                $reaction->delete();
                return response()->json([
                    'message'=>'reaction removed',
                ],200);
            }
            $reaction->update([
                'type'=>$data['type'],
            ]);
            return response()->json([
                'message'=>'reaction update',
                'data'=>$reaction,
            ],200);
        }

        $newReaction=Reactions::create([
            'user_id'=>$userId,
            'reactionable_id'=>$data['id'],
            'reactionable_type'=>$modelType,
            'type'=>$data['type'],
        ]);
        return response()->json([
            'message'=>'reaction added',
            'data'=>$newReaction,
        ],201);
    }
}