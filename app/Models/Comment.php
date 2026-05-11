<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Comment মডেল - পোস্টে কমেন্ট
class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'post_id',
        'body',
    ];

    // কমেন্টটি কোন ইউজারের
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // কমেন্টটি কোন পোস্টে
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
