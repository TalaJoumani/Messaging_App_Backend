<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreChatRequest;
use App\Http\Requests\UpdateChatRequest;
use Illuminate\Http\Request;
use App\Service\ChatService;

class ChatController extends Controller
{
    protected ChatService $chatService;
    public function __construct(ChatService $chatService)
    {
        $this->chatService=$chatService;
    }
    //insert chat
    public function indexChat(Request $request){
       $chats=$this->chatService->getChats(auth('sanctum')->id(),$request->query('name'));
         return response()->json([  
            'chats'=>$chats
         ]);
        }

        //leave chat
        public function leaveChat(Request $request){
         $id=$request->id;
           $result=$this->chatService->leaveChat($id,auth('sanctum')->id());
           return $result;
        }
          

        //update name  group
        public function updateChat(UpdateChatRequest $updateChatRequest){
        $result=$this->chatService->updateChat($updateChatRequest->query('id'),auth('sanctum')->id());
         
         return response()->json([
            'message'=>'group name updated',
            'chat'=>$result
         ]);
        }

        //add chat
        public function storeChat(StoreChatRequest $storeChatRequest){
            $result=$this->chatService->createChat($storeChatRequest->validated(),auth('sanctum')->id());
            return $result;
        }

        //delete chat
        public function deleteChat(Request $request){
         $result=$this->chatService->deleteChat($request->query('id'));
         return $result;

        }
}