<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favourite;


class FavouriteController extends Controller
{
    //add fav
   public function addFav(Request $request) {
    $request->validate([
        'type' => 'required|in:message,chat', 
        'id'   => 'required|integer',
    ]);

    $userId = auth('sanctum')->id();
    $column = $request->type . '_id'; 
    $favorite = Favourite::where('user_id', $userId)
                        ->where($column, $request->id)
                        ->first();

    if ($favorite) {
        $favorite->delete();
        return response()->json(['message' => 'Removed from favorites']);
    }
    Favourite::create([
        'user_id' => $userId,
        $column   => $request->id
    ]);

    return response()->json(['message' => 'Added to favorites']);
}



    //show fav
    public function indexFav(){
    $userId = auth('sanctum')->id();
    $fav=Favourite::where('user_id',$userId)->with(['message:id,text,user_sender,created_at','message.sender:id,name','chat:id,name,type_chat'])
    ->latest()->get();

    return response()->json([
        'message'=>'your fav',
        'data'=>$fav,
    ],200);
    }
}
