<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favourite extends Model
{
    protected $fillable = [
        'user_id',
        'message_id',
        'chat_id',
    ];


    public function message(){
        return $this->belongsTo(Message::class,'message_id');
    }


    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }


    public function chat(){
        return $this->belongsTo(Chat::class,'chat_id');
    }
}
