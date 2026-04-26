<?php
namespace App\Service; 
use App\Models\Message;
use App\Models\Participants;
use App\Models\Chat;

class MessageService{
    public function sendMessage(array $data){
        $user_sender=auth('sanctum')->id();
        $is_participant=Participants::where('chat_id',$data['chat_id'])->where('user_id',$user_sender)->exists();
        if(!$is_participant){
            return response()->json([
                'message'=>'you are not authorized to  send messagesin this chat',
            ],403);
        }
        $message=Message::create([
            'user_sender'=>$user_sender,
            'user_receiver'=>$data['user_receiver']??null,
            'chat_id'=>$data['chat_id'],
            'text'=>$data['text'],
            'type'=>'message',
            'is_read'=>false,
        ]);


        return response()->json([
            'message'=>'Message sent!',
            'data'=>$message->load('sender'),
        ],201);
    }

     public function getMessage($chatId,$userId){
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
    public function deleteMessage($messageId,$userId){
        $message=Message::find($messageId);
        if(!$message || $message->user_sender!=$userId){
            return response()->json([
                'message'=>'unauthorized or message not found',
            ],403);
        }
        $message->delete();
        return response()->json([
            'message'=>'message deleted',
        ]);
    }

     //update mesage
    public function updateMessage($messageId,$newText,$userId){
        $message=Message::find($messageId);
        if(!$message || $message->user_sender!==$userId){
            return response()->json([
                'message'=>'unauthorized or message not found ',
            ],403);
        }
        $message->update([
            'text'=>$newText,
        ]);

            return response()->json([
                'message'=>'message updated',
                'data'=>$message,
            ]);

    }


      //search message
    public function searchMessage($chatId,$keyWord){
        $chatExists=Chat::where('id',$chatId)->exists();
        $messages=Message::where('chat_id',$chatId)->where('text','like',"%{$keyWord}%")->get();
         if(!$chatExists){
            return response()->json([
                'message'=>'this chat not found',
            ]);
         }

         if($messages->isEmpty()){
             return response()->json([
                'message'=>'this message not found in this chat',
            ]);
         }
        return response()->json([
            'data'=>$messages,
        ]);
        }
}