<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable,HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone',
        'profile_photo',
        'status',
        'brith',
        'password',
    ];


     public function sentMessages(){
        return $this->hasMany(Message::class,'user_sender');
    }


    public function receivedMessages(){
        return $this->hasMany(Message::class,'user_receiver');
    }


    public function chats(){
        return $this->belongsToMany(Chat::class,'participants');
    }


    public function stories(){
        return $this->hasMany(Story::class,'user_id');
    }


    public function favourites(){
        return $this->belongsToMany(Message::class,'favourites')->withPivot('chat_id')->withTimestamps();
    }


    public function favouriteChat(){
        return $this->belongsToMany(Chat::class,'favourites','user_id','chat_id')->withTimestamps();
    }

    public function reactions(){
        return $this->hasMany(Reactions::class,'user_id');
    }
    
    public function notifications()
    {
        return $this->hasMany(Notification::class,'user_id')->latest();
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
