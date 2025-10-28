<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = ['name','email','password','role','profile_photo_path'];
    protected $hidden = ['password','remember_token'];

    public function saving(){ return $this->hasOne(Saving::class); }
    public function transactions(){ return $this->hasMany(Transaction::class); }
}
