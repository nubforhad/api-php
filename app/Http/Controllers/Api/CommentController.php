<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\JsonResponse;

// Comment Controller - পোস্টে কমেন্ট করা ও মুছে ফেলা
// Nested Resource: /api/posts/{post}/comments
class CommentController extends Controller
{
    // একটি পোস্টের সব কমেন্ট (GET /api/posts/{post}/comments)
    public function index(Post $post): JsonResponse
    {
        $comments = $post->comments()->with('user')->latest()->paginate(10);

        return response()->json([
            'data' => CommentResource::collection($comments),
            'meta' => [
                'current_page' => $comments->currentPage(),
                'last_page' => $comments->lastPage(),
                'per_page' => $comments->perPage(),
                'total' => $comments->total(),
            ],
        ]);
    }

    // নতুন কমেন্ট করা (POST /api/posts/{post}/comments) - Auth Required
    public function store(StoreCommentRequest $request, Post $post): JsonResponse
    {
        $comment = $post->comments()->create([
            'user_id' => auth()->id(),
            'body' => $request->validated()['body'],
        ]);

        $comment->load('user');

        return response()->json([
            'message' => 'Comment added! / কমেন্ট যোগ হয়েছে!',
            'data' => new CommentResource($comment),
        ], 201);
    }

    // কমেন্ট মুছে ফেলা (DELETE /api/posts/{post}/comments/{comment}) - Auth Required
    public function destroy(Post $post, Comment $comment): JsonResponse
    {
        // নিশ্চিত করা যে কমেন্টটি এই পোস্টের
        if ($comment->post_id !== $post->id) {
            return response()->json([
                'message' => 'Comment not found for this post.',
            ], 404);
        }

        // শুধুমাত্র কমেন্টের মালিক মুছতে পারবে
        if ($comment->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized! / আপনি শুধু নিজের কমেন্ট মুছতে পারবেন!',
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted! / কমেন্ট মুছে ফেলা হয়েছে!',
        ]);
    }
}
