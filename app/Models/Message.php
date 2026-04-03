<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable=[
       'user_sender',
       'user_receiver',
       'chat_id',
       'text',
       'type',
       'is_read',
    ];


    public function sender(){
        return $this->belongsTo(User::class,'user_sender');
    }


    public function receiver(){
        return $this->belongsTo(User::class,'user_receiver');
    }

    public function chat(){
        return $this->belongsTo(Chat::class,'chat_id');
    }


    public function favouritedBy(){
        return $this->belongsToMany(User::class,'favourites');
    }


    
     public function reactions(){
      return $this->morphMany(Reactions::class,'reactionable');
     }

}
