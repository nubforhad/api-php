<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// API Resource - API response কে সুন্দরভাবে ফরম্যাট করে
// এটি ডাটাবেস থেকে আসা ডাটাকে JSON আকারে পাঠায়
class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'posts_count' => $this->whenCounted('posts'), // পোস্ট সংখ্যা (শুধুমাত্র যখন withCount ব্যবহার হবে)
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
