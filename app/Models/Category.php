<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Category মডেল - ব্লগ পোস্টের ক্যাটাগরি
// মডেল (Model) হলো ডাটাবেস টেবিলের প্রতিনিধি
class Category extends Model
{
    use HasFactory;

    // $fillable - কোন কোন ফিল্ডে ডাটা ইনসার্ট করা যাবে তা নির্ধারণ করে
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    // রিলেশনশিপ: একটি ক্যাটাগরিতে অনেক পোস্ট থাকতে পারে
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
