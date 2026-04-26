<?php
namespace App\Service;
use App\Models\Favourite;
use Illuminate\Http\Request;

class FavouriteService{
      //add fav
   public function addFav(array $data) {
  
    $userId = auth('sanctum')->id();
    $column = $data['type']. '_id'; 
    $favorite = Favourite::where('user_id', $userId)->where($column, $data['id'])->first();

    if ($favorite) {
        $favorite->delete();
        return response()->json([
            'message' => 'Removed from favorites'
            ]);
    }
    Favourite::create([
        'user_id' => $userId,
        $column   => $data['id'],
    ]);

    return response()->json([
        'message' => 'Added to favorites'
        ]);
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