<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddStoryRequest;
use App\Http\Requests\HideStoryRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Story;
use  App\images\ImageUpload;
use App\Service\StoryService;

class StoryController extends Controller
{
    protected StoryService $storyService;
    public function __construct(StoryService $storyService)
    {
        $this->storyService=$storyService;
    }

    //add story
    public function addStory(AddStoryRequest $addStoryRequest){
       $result=$this->storyService->addStory($addStoryRequest->file('photo'),auth('sanctum')->id());
       return $result;
    }

    //show stories before 24h
    public function getStory(){
       $result=$this->storyService->getStory();
       return $result;
    }
    
    
    //delete story
    public function hideStory(HideStoryRequest $hideStoryRequest){
       $result=$this->storyService->hideStory($hideStoryRequest->id,auth('sanctum')->id());
       return $result;
    }
}
