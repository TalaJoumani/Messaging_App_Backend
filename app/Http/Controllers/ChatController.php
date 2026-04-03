<?php

namespace App\Http\Controllers;
use App\Models\Chat;
use App\Models\Participants;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    //insert chat
    public function storeChat(Request $request){
        $request->validate([
            'type_chat'=>'required|in:private,group',
            'user_ids'=>'required|array',
            'name'=>'required_if:type_chat,group|string|max:255'
        ]);

        if($request->type_chat==='private' && count($request->user_ids)>1){
            return response()->json([
                'message'=>'private chat can only between two users',
            ],422);
        }
        $authId=auth('sanctum')->id();
        $recieverId=$request->user_ids[0];
        if ($request->type_chat === 'private') {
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
            'type_chat'=>$request->type_chat,
            'name'=>$request->type_chat==='group'?$request->name:null,
        ]);

        $participants=$request->user_ids;
        $participants[]=auth('sanctum')->id();
        foreach(array_unique($participants)as $userId){
            Participants::create([
                'chat_id'=>$chat->id,
                'user_id'=>$userId,
            ]);
        }

        return response()->json([
            'message'=>'chat created',
            'chat'=>$chat->load('partiicipants.user:id,name'),
        ],201);
        }

       //show chat
        public function indexChat(){
            $userId=auth('sanctum')->id();
            $chats=Chat::whereHas('partiicipants',function($query)use($userId){
                $query->where('user_id',$userId);
            })->with(['partiicipants.user','messages'=>function($q){
                $q->latest()->first();
            }])->get();
            return response()->json([
                'message'=>'all chats on your account',
                'chats'=>$chats,
            ]);
        }


        //delete chat
        public function deleteChat(Request $request){
            $id=$request->query('id');
            if(!$id){
                return response()->json([
                    'message'=>'chat not found',
                ],422);
            }
            $chat=Chat::find($id);
            if(!$chat){
                return response()->json([
                    'message'=>'can not found',
                ],404);
            }
            $isParticipants=Participants::where('user_id',auth('sanctum')->id())->exists();
            if(!$isParticipants){
                return response()->json([
                    'message'=>'unauthoried',
                ],403);
            }
            $chat->delete();
            return response()->json([
                'message'=>'chat and all its message deleted',
            ]);
        }

        //search chat
        public function searchChat(Request $request){
            $name=$request->query('name');
            $userId=auth('sanctum')->id();
           if(!$name){
                return response()->json([
                    'message'=>'you must inter name',
                ]);
            }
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

            return response()->json([
                'message'=>'your chats',
                'count'=>$chats->count(),
                'data'=>$chats,
            ]);
        }

        //leave chat
        public function leaveChat(Request $request){
            $chatId=$request->query('id');
            $userId=auth('sanctum')->id();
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


        //update name  group
        public function updateChat(Request $request){
         $chatId=$request->query('id');
         $newName=$request->name;
         $chat=Chat::find($chatId);
         if(!$chat){
            return response()->json([
                'message'=>'you must select chat',
            ],404);
         }
         if($chat->type_chat !=='group'){
            return response()->json([
                'message'=>'you can updatenames for group chats',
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