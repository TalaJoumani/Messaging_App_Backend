<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User;

class Chat extends Model
{
      protected $fillable = [
      'type_chat',
      'name',
      ];


      public function users(){
        return $this->belongsToMany(User::class,'participants');
      }


      public function messages(){
        return $this->hasMany(Message::class,'chat_id');
      }


      public function partiicipants(){
        return $this->hasMany(Participants::class,'chat_id');
      }


      public function favouritedBy(){
        return $this->belongsToMany(User::class,'favourites');
      }
}
