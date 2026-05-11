<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Post মডেল - ব্লগ পোস্ট
// এখানে BelongsTo এবং HasMany রিলেশনশিপ দেখানো হয়েছে
class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'body',
        'image',
        'status',
    ];

    // রিলেশনশিপ: পোস্টটি কোন ইউজারের (Many to One / BelongsTo)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // রিলেশনশিপ: পোস্টটি কোন ক্যাটাগরিতে
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // রিলেশনশিপ: একটি পোস্টে অনেক কমেন্ট থাকতে পারে
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
