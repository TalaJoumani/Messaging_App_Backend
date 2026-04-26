<?php

namespace App\Http\Controllers;
use App\Http\Requests\AddReactionRequest;
use App\Service\ReactionService;
use Illuminate\Http\JsonResponse;

class ReactionsController extends Controller
{
   protected $reactionService;
   public function __construct(ReactionService $reactionService)
   {
        $this->reactionService=$reactionService;
   }

   public function addRec(AddReactionRequest $addReactionRequest){
    $result=$this->reactionService->addRec($addReactionRequest->validated());
    return $result;
   }
}
