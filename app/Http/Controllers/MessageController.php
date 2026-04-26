<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Http\Requests\DeleteMessageRequest;
use App\Http\Requests\SendMessageRequest;
use App\Http\Requests\GetMessageRequest;
use App\Http\Requests\UpdateMessageRequest;
use App\Service\MessageService;
use Illuminate\Http\Request;

class MessageController extends Controller
{
     protected MessageService $messageService;
    public function __construct(MessageService $messageService)
    {
        $this->messageService=$messageService;
    }

    public function sendMessage(SendMessageRequest $sendMessageRequest){
       $result=$this->messageService->sendMessage($sendMessageRequest->validated());
       return $result;
    }

    //show messages
    public function getMessage(GetMessageRequest $getMessageRequest){
       $result=$this->messageService->getMessage($getMessageRequest->chat_id,auth('sanctum')->id());
       return $result;
    }


    //delete message
    public function deleteMessage(DeleteMessageRequest $deleteMessageRequest){
       $messageId=$deleteMessageRequest->id;
       $result=$this->messageService->deleteMessage($messageId,auth('sanctum')->id());
       return $result;
    }



    //update mesage
    public function updateMessage(UpdateMessageRequest $updateMessageRequest){
       $result=$this->messageService->updateMessage($updateMessageRequest->message_id,$updateMessageRequest->text,auth('sanctum')->id());
       return $result;
    }


    //search message
    public function searchMessage(Request $request){
        $chatId=$request->query('chat_id');
        $keyWord=$request->query('keyWord');
         if(!$keyWord){
             return response()->json([
                    'message'=>'you must enter key word',
                ]);
        }
       $result=$this->messageService->searchMessage($chatId,$keyWord);
       return $result;
        }
}
