<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// posts টেবিল - ব্লগ পোস্ট সংরক্ষণের জন্য
// এখানে Foreign Key ব্যবহার করা হয়েছে (user_id, category_id)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // কোন ইউজার পোস্ট করেছে (ইউজার ডিলিট হলে পোস্টও ডিলিট হবে)
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // কোন ক্যাটাগরিতে পোস্ট
            $table->string('title'); // পোস্টের শিরোনাম
            $table->string('slug')->unique(); // URL-friendly শিরোনাম
            $table->text('body'); // পোস্টের মূল বিষয়বস্তু
            $table->string('image')->nullable(); // ছবির পাথ (ঐচ্ছিক)
            $table->enum('status', ['draft', 'published'])->default('draft'); // পোস্টের অবস্থা
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
