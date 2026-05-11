<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\PostController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - API রাউট
|--------------------------------------------------------------------------
|
| সব API রাউট এখানে ডিফাইন করা হয়
| প্রতিটি রাউটের URL, HTTP Method এবং Controller মেথড নির্ধারণ করা হয়
|
| HTTP Methods:
|   GET    = ডাটা পড়া (Read)
|   POST   = নতুন ডাটা তৈরি (Create)
|   PUT    = ডাটা আপডেট (Update)
|   DELETE = ডাটা মুছে ফেলা (Delete)
|
*/

// ===== পাবলিক রাউট (লগইন ছাড়াই অ্যাক্সেস করা যাবে) =====

// Authentication রাউট
Route::post('/register', [AuthController::class, 'register']); // রেজিস্ট্রেশন
Route::post('/login', [AuthController::class, 'login']); // লগইন

// পাবলিক ডাটা - যেকেউ দেখতে পারবে
Route::get('/categories', [CategoryController::class, 'index']); // সব ক্যাটাগরি
Route::get('/categories/{category}', [CategoryController::class, 'show']); // একটি ক্যাটাগরি
Route::get('/posts', [PostController::class, 'index']); // সব পোস্ট
Route::get('/posts/{post}', [PostController::class, 'show']); // একটি পোস্ট
Route::get('/posts/{post}/comments', [CommentController::class, 'index']); // পোস্টের কমেন্ট

// ===== প্রাইভেট রাউট (লগইন আবশ্যক - Sanctum Token দরকার) =====
// middleware('auth:sanctum') - এই গ্রুপের রাউটগুলোতে Bearer Token পাঠাতে হবে
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']); // লগআউট
    Route::get('/profile', [AuthController::class, 'profile']); // নিজের প্রোফাইল

    // Category CRUD (Create, Update, Delete - Auth Required)
    Route::post('/categories', [CategoryController::class, 'store']); // নতুন ক্যাটাগরি
    Route::put('/categories/{category}', [CategoryController::class, 'update']); // আপডেট
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']); // ডিলিট

    // Post CRUD
    Route::post('/posts', [PostController::class, 'store']); // নতুন পোস্ট
    Route::put('/posts/{post}', [PostController::class, 'update']); // আপডেট
    Route::delete('/posts/{post}', [PostController::class, 'destroy']); // ডিলিট

    // Comment
    Route::post('/posts/{post}/comments', [CommentController::class, 'store']); // কমেন্ট করা
    Route::delete('/posts/{post}/comments/{comment}', [CommentController::class, 'destroy']); // কমেন্ট মুছা
});
