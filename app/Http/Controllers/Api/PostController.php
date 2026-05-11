<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Post Controller - ব্লগ পোস্টের CRUD অপারেশন
class PostController extends Controller
{
    // সব পোস্ট দেখানো (GET /api/posts)
    // with() - Eager Loading (একবারে সব রিলেশন লোড করে, N+1 সমস্যা এড়ায়)
    public function index(Request $request): JsonResponse
    {
        $query = Post::with(['user', 'category'])->withCount('comments');

        // ফিল্টারিং - status দিয়ে ফিল্টার করা যাবে
        // উদাহরণ: GET /api/posts?status=published
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // ক্যাটাগরি দিয়ে ফিল্টার
        // উদাহরণ: GET /api/posts?category_id=1
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // সার্চ - টাইটেল বা বডিতে সার্চ
        // উদাহরণ: GET /api/posts?search=laravel
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $posts = $query->latest()->paginate(10); // latest() = সর্বশেষ পোস্ট আগে

        return response()->json([
            'data' => PostResource::collection($posts),
            'meta' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
            ],
        ]);
    }

    // নতুন পোস্ট তৈরি (POST /api/posts) - Auth Required
    public function store(StorePostRequest $request): JsonResponse
    {
        // auth()->id() - লগইন করা ইউজারের ID
        $post = Post::create([
            ...$request->validated(),
            'user_id' => auth()->id(),
        ]);

        $post->load(['user', 'category']);

        return response()->json([
            'message' => 'Post created! / পোস্ট তৈরি হয়েছে!',
            'data' => new PostResource($post),
        ], 201);
    }

    // একটি পোস্ট দেখানো (GET /api/posts/{post})
    public function show(Post $post): JsonResponse
    {
        // load() - Lazy Eager Loading (প্রয়োজনে রিলেশন লোড করা)
        $post->load(['user', 'category', 'comments.user']);
        $post->loadCount('comments');

        return response()->json([
            'data' => new PostResource($post),
        ]);
    }

    // পোস্ট আপডেট (PUT /api/posts/{post}) - Auth Required
    // শুধুমাত্র পোস্টের মালিক আপডেট করতে পারবে
    public function update(UpdatePostRequest $request, Post $post): JsonResponse
    {
        // Authorization - শুধুমাত্র পোস্টের মালিক
        if ($post->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized! You can only update your own posts. / আপনি শুধু নিজের পোস্ট আপডেট করতে পারবেন!',
            ], 403); // 403 = Forbidden
        }

        $post->update($request->validated());
        $post->load(['user', 'category']);

        return response()->json([
            'message' => 'Post updated! / পোস্ট আপডেট হয়েছে!',
            'data' => new PostResource($post),
        ]);
    }

    // পোস্ট ডিলিট (DELETE /api/posts/{post}) - Auth Required
    public function destroy(Post $post): JsonResponse
    {
        if ($post->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized! / আপনি শুধু নিজের পোস্ট মুছতে পারবেন!',
            ], 403);
        }

        $post->delete();

        return response()->json([
            'message' => 'Post deleted! / পোস্ট মুছে ফেলা হয়েছে!',
        ]);
    }
}
