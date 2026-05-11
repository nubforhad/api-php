<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// User মডেল - ইউজার/লেখক এর তথ্য রাখে
// HasApiTokens - Sanctum API টোকেন ব্যবহারের জন্য
// HasFactory - ফ্যাক্টরি দিয়ে টেস্ট ডাটা তৈরির জন্য
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // $fillable - এই ফিল্ডগুলো mass assignment এ পূরণ করা যাবে
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // $hidden - API response এ এই ফিল্ডগুলো দেখাবে না (সিকিউরিটি)
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // রিলেশনশিপ: একজন ইউজারের অনেক পোস্ট থাকতে পারে (One to Many)
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    // রিলেশনশিপ: একজন ইউজারের অনেক কমেন্ট থাকতে পারে
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
