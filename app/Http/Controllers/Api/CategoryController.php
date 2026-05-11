<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

// Category Controller - ক্যাটাগরির CRUD (Create, Read, Update, Delete) অপারেশন
// RESTful API এর ৫টি মূল মেথড: index, show, store, update, destroy
class CategoryController extends Controller
{
    // সব ক্যাটাগরি দেখানো (GET /api/categories)
    public function index(): JsonResponse
    {
        // withCount('posts') - প্রতিটি ক্যাটাগরিতে কতটি পোস্ট আছে তা গণনা করে
        // paginate(10) - প্রতি পেজে ১০টি ক্যাটাগরি দেখাবে (Pagination)
        $categories = Category::withCount('posts')->paginate(10);

        return response()->json([
            'data' => CategoryResource::collection($categories),
            'meta' => [
                'current_page' => $categories->currentPage(),
                'last_page' => $categories->lastPage(),
                'per_page' => $categories->perPage(),
                'total' => $categories->total(),
            ],
        ]);
    }

    // নতুন ক্যাটাগরি তৈরি (POST /api/categories) - Auth Required
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        // validated() - শুধুমাত্র ভ্যালিডেটেড ডাটা নেয়
        $category = Category::create($request->validated());

        return response()->json([
            'message' => 'Category created! / ক্যাটাগরি তৈরি হয়েছে!',
            'data' => new CategoryResource($category),
        ], 201); // 201 = Created (নতুন রিসোর্স তৈরি হয়েছে)
    }

    // একটি ক্যাটাগরি দেখানো (GET /api/categories/{category})
    // Route Model Binding - Laravel অটোমেটিক ID থেকে মডেল খুঁজে দেয়
    public function show(Category $category): JsonResponse
    {
        $category->loadCount('posts');

        return response()->json([
            'data' => new CategoryResource($category),
        ]);
    }

    // ক্যাটাগরি আপডেট (PUT /api/categories/{category}) - Auth Required
    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        $category->update($request->validated());

        return response()->json([
            'message' => 'Category updated! / ক্যাটাগরি আপডেট হয়েছে!',
            'data' => new CategoryResource($category),
        ]);
    }

    // ক্যাটাগরি ডিলিট (DELETE /api/categories/{category}) - Auth Required
    public function destroy(Category $category): JsonResponse
    {
        $category->delete();

        return response()->json([
            'message' => 'Category deleted! / ক্যাটাগরি মুছে ফেলা হয়েছে!',
        ]);
    }
}
