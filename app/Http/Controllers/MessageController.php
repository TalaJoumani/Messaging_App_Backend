<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Participants;
use App\Models\Reactions;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function sendMessage(Request $request){
        $request->validate([
            'chat_id'=>'required|exists:chats,id',
            'user_receiver'=>'nullable|exists:users,id',
            'text'=>'required|string',
        ]);

        $user_sender=auth('sanctum')->id();
        $is_participant=Participants::where('chat_id',$request->chat_id)->where('user_id',$user_sender)->exists();
        if(!$is_participant){
            return response()->json([
                'message'=>'you are not authorized to  send messagesin this chat',
            ],403);
        }
        $message=Message::create([
            'user_sender'=>$user_sender,
            'user_receiver'=>$request->user_receiver,
            'chat_id'=>$request->chat_id,
            'text'=>$request->text,
            'type'=>'message',
            'is_read'=>false,
        ]);


        return response()->json([
            'message'=>'Message sent!',
            'data'=>$message->load('sender'),
        ],201);
    }

    //show messages
    public function getMessage(Request $request){
        $chatId=$request->query('chat_id');
        $userId=auth('sanctum')->id();
        $isParticipant=Participants::where('chat_id',$chatId)->where('user_id',$userId)->exists();
        if(!$isParticipant){
            return response()->json([
                'message'=>'unauthorized',
            ],403);
        }
        $messages=Message::where('chat_id',$chatId)->with(['sender:id,name','reactions.user:id,name'])->latest()->get();
        Message::where('chat_id',$chatId)->where('user_receiver',$userId)->where('is_read',0)->update(['is_read'=>1]);
        return response()->json([
            'message'=>$messages,
        ]);
    }


    //delete message
    public function deleteMessage(Request $request){
        $id=$request->query('id');
        $userId=auth('sanctum')->id();
        $message=Message::find($id);
        if(!$message || $message->user_sender!=$userId){
            return response()->json([
                'message'=>'unauthorized',
            ],403);
        }
        $message->delete();
        return response()->json([
            'message'=>'message deleted',
        ]);
    }



    //update mesage
    public function updateMessage(Request $request){
        $id=$request->query('id');
        $request->validate([
             'text'=>'required|string',
        ]);
        $userId=auth('sanctum')->id();
        $message=Message::find($id);
        if(!$id){
                return response()->json([
                'message'=>'you must select message',
            ]);
        }
        if(!$message || $message->user_sender!==$userId){
            return response()->json([
                'message'=>'unauthorized',
            ],403);
        }
        $message->update([
            'text'=>$request->text
        ]);

            return response()->json([
                'message'=>'message updated',
                'data'=>$message,
            ]);

    }


    //search message
    public function searchMessage(Request $request){
        $chatId=$request->query('chat_id');
        $keyWord=$request->query('keyWord');
         if(!$keyWord){
             return response()->json([
                    'message'=>'you must inter key word',
                ]);
        }
        $messages=Message::where('chat_id',$chatId)->where('text','like',"%{$keyWord}%")->get();

        return response()->json([
            'data'=>$messages,
        ]);
        }
}
