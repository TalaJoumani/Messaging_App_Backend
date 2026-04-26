<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddFavouriteRequest;
use App\Models\Favourite;
use App\Service\FavouriteService;


class FavouriteController extends Controller
{
    protected $fvouriteSerice;
    public function __construct(FavouriteService $favouriteService)
    {
        $this->fvouriteSerice=$favouriteService;
    }


    //add fav
   public function addFav(AddFavouriteRequest $addFavouriteRequest) {
   $result=$this->fvouriteSerice->addFav($addFavouriteRequest->validated());

    return response()->json([
        'favourites'=>$result,
    ]);
}



    //show fav
    public function indexFav(){
      $favourites=$this->fvouriteSerice->indexFav();
       return response()->json([
        'favourites'=>$favourites,
    ]);
    }
}
