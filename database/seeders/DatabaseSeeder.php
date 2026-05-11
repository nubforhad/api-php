<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

// Seeder - ডাটাবেসে স্যাম্পল ডাটা যোগ করে
// কমান্ড: php artisan db:seed
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // টেস্ট ইউজার তৈরি (এই ইমেইল-পাসওয়ার্ড দিয়ে লগইন করতে পারবেন)
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@blog.com',
            'password' => Hash::make('password123'),
        ]);

        $user2 = User::create([
            'name' => 'Forhad',
            'email' => 'forhad@blog.com',
            'password' => Hash::make('password123'),
        ]);

        // ক্যাটাগরি তৈরি
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Tech related posts / প্রযুক্তি বিষয়ক পোস্ট'],
            ['name' => 'Programming', 'slug' => 'programming', 'description' => 'Programming tutorials / প্রোগ্রামিং টিউটোরিয়াল'],
            ['name' => 'Laravel', 'slug' => 'laravel', 'description' => 'Laravel framework posts / লারাভেল ফ্রেমওয়ার্ক'],
            ['name' => 'JavaScript', 'slug' => 'javascript', 'description' => 'JavaScript related / জাভাস্ক্রিপ্ট'],
            ['name' => 'Database', 'slug' => 'database', 'description' => 'Database management / ডাটাবেস'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // স্যাম্পল পোস্ট তৈরি
        $posts = [
            [
                'user_id' => $admin->id,
                'category_id' => 3,
                'title' => 'Laravel REST API শেখা',
                'slug' => 'learn-laravel-rest-api',
                'body' => 'Laravel দিয়ে REST API তৈরি করা খুবই সহজ। এই টিউটোরিয়ালে আমরা শিখব কিভাবে CRUD API বানাতে হয়।',
                'status' => 'published',
            ],
            [
                'user_id' => $admin->id,
                'category_id' => 2,
                'title' => 'PHP OOP Basics',
                'slug' => 'php-oop-basics',
                'body' => 'Object Oriented Programming (OOP) হলো প্রোগ্রামিং এর একটি পদ্ধতি যেখানে সবকিছু অবজেক্ট হিসেবে তৈরি করা হয়।',
                'status' => 'published',
            ],
            [
                'user_id' => $user2->id,
                'category_id' => 4,
                'title' => 'JavaScript Fetch API',
                'slug' => 'javascript-fetch-api',
                'body' => 'Fetch API দিয়ে সহজেই REST API কল করা যায়। এটি XMLHttpRequest এর আধুনিক বিকল্প।',
                'status' => 'published',
            ],
            [
                'user_id' => $user2->id,
                'category_id' => 1,
                'title' => 'AI এর ভবিষ্যৎ',
                'slug' => 'future-of-ai',
                'body' => 'কৃত্রিম বুদ্ধিমত্তা (AI) দ্রুত এগিয়ে যাচ্ছে। এটি আমাদের জীবনকে কিভাবে পরিবর্তন করবে তা নিয়ে আলোচনা।',
                'status' => 'draft',
            ],
        ];

        foreach ($posts as $postData) {
            $post = Post::create($postData);

            // প্রতিটি published পোস্টে কিছু কমেন্ট যোগ করা
            if ($postData['status'] === 'published') {
                Comment::create([
                    'user_id' => $user2->id,
                    'post_id' => $post->id,
                    'body' => 'দারুণ পোস্ট! অনেক কিছু শিখলাম। ধন্যবাদ!',
                ]);

                Comment::create([
                    'user_id' => $admin->id,
                    'post_id' => $post->id,
                    'body' => 'খুব ভালো লেখা হয়েছে, আরো পোস্ট চাই!',
                ]);
            }
        }
    }
}
