<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Post Resource - পোস্টের ডাটা ফরম্যাট করে API response এ পাঠায়
// whenLoaded() - শুধুমাত্র যখন রিলেশন লোড করা হবে তখনই দেখাবে
class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'body' => $this->body,
            'image' => $this->image,
            'status' => $this->status,
            'author' => new UserResource($this->whenLoaded('user')), // লেখকের তথ্য
            'category' => new CategoryResource($this->whenLoaded('category')), // ক্যাটাগরির তথ্য
            'comments' => CommentResource::collection($this->whenLoaded('comments')), // কমেন্টসমূহ
            'comments_count' => $this->whenCounted('comments'),
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
