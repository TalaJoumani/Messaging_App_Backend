<?php
namespace App\Service; 
use App\Models\Chat;
use App\Models\Participants;    

class ChatService
{
    public function getChats($userId,$name=null)
    {
          $chats=Chat::whereHas('partiicipants',function($query)use($userId){
                $query->where('user_id',$userId);
                })->where(function($query)use($name,$userId){
                     $query->where('name','like',"%{$name}%")->orWhereHas('partiicipants',function($q)use($name,$userId){
                $q->where('user_id','!=',$userId)->whereHas('user',function($u)use($name){
                    $u->where('name','like',"%{$name}%");
                });
            });
            })->with(['partiicipants.user','messages'=>function($q){
                $q->latest()->limit(1);
            }])->get();

        return $chats;
    }

    public function createChat(array $data)
    {
         if($data['type_chat']==='private' && count($data['user_ids'])>1){
            return response()->json([
                'message'=>'private chat can only between two users',
            ],422);
        }
        $authId=auth('sanctum')->id();
        $recieverId=$data['user_ids'][0];
        if ($data['type_chat'] === 'private') {
        $existingChat = Chat::where('type_chat', 'private')
            ->whereHas('partiicipants', function ($query) use ($authId) {
                $query->where('user_id', $authId);
            })
            ->whereHas('partiicipants', function ($query) use ($recieverId) {
                $query->where('user_id', $recieverId);
            })
            ->first();

        if ($existingChat) {
            return response()->json([
                'message' => 'chat already created',
                'chat' => $existingChat->load('partiicipants.user:id,name')
            ], 200);
        }
    }
        $chat=Chat::create([
            'type_chat'=>$data['type_chat'],
            'name'=>$data['type_chat']==='group'?$data['name']:null,
        ]);

        $participants=$data['user_ids'];
        $participants[]=auth('sanctum')->id();
        foreach(array_unique($participants)as $userId){
            Participants::create([
                'chat_id'=>$chat->id,
                'user_id'=>$userId,
            ]);
        }

        return $chat;
    }

    public function leaveChat($chatId,$userId)
    {
        $chat=Chat::find($chatId);
        if(!$chat){
            return response()->json([
                'message'=>'chat not found',
            ],404);
        }
        if($chat->type_chat==='private'){
            return response()->json([
                'message'=>'you cannot leave a private chat',
            ],400);
        }
        $deleted=Participants::where('chat_id',$chatId)->where('user_id',$userId)->delete();
        if($deleted){
            return response()->json([
                'message'=>'you left the chat',
            ]);
        }
        return response()->json([
            'message'=>' you are not participant',
        ],404);
    }

    public function deleteChat($chatId){
        $chat=Chat::find($chatId);
        if(!$chat){
            return response()->json([
                'message'=>'chat not found',
            ],404);
        }
        $chat->delete();
        return response()->json([
            'message'=>'chat and all its message deleted',
        ]);
    }

    public function updateChat($chatId,$newName)
    {
         $chat=Chat::find($chatId);
         if(!$chat){
            return response()->json([
                'message'=>'you must select chat',
            ],404);
         }
         if($chat->type_chat !=='group'){
            return response()->json([
                'message'=>'you can update names for group chats',
            ],400);
         }
         $chat->update([
            'name'=>$newName
         ]);
         return response()->json([
            'message'=>'group name updated',
            'chat'=>$chat
         ]);
    }
}