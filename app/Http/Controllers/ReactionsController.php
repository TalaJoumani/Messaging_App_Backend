<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Reactions;
use App\Models\Story;
use Illuminate\Http\Request;

class ReactionsController extends Controller
{
    //add reaction
    public function addRec(Request $request){
        $request->validate([
            'id'=>'required|integer',
            'type'=>'required|in:like,haha,heart,love',
            'model'=>'required|in:message,story',
        ]);
        $userId=auth('sanctum')->id();
        $modelType=$request->model==='message'?Message::class:Story::class;
        if($request->model==='story'){
            $storyCheck=Story::where('id',$request->id)->where('visibility',true)->first();
            if(!$storyCheck){
                return response()->json([
                    'message'=>'story not found',
                ],404);
            }
        }
        $reaction=Reactions::where([
            'user_id'=>$userId,
            'reactionable_id'=>$request->id,
            'reactionable_type'=>$request->modelType,
        ])->first();

        if($reaction){
            if($reaction->type===$request->type){
                $reaction->delete();
                return response()->json([
                    'message'=>'reaction removed',
                ]);
            }
            $reaction->update([
                'type'=>$request->type,
            ]);
            return response()->json([
                'message'=>'reaction update',
                'data'=>$reaction,
            ]);
        }

        $newReaction=Reactions::create([
            'user_id'=>$userId,
            'reactionable_id'=>$request->id,
            'reactionable_type'=>$modelType,
            'type'=>$request->type,
        ]);
        return response()->json([
            'message'=>'reaction added',
            'data'=>$newReaction,
        ],201);
    }
}
