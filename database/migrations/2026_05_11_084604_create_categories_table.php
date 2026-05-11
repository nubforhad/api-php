<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// মাইগ্রেশন (Migration) - ডাটাবেস টেবিল তৈরি করার জন্য ব্যবহার হয়
// এটি categories টেবিল তৈরি করবে
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // অটো ইনক্রিমেন্ট প্রাইমারি কী
            $table->string('name'); // ক্যাটাগরির নাম
            $table->string('slug')->unique(); // URL-friendly নাম (unique হতে হবে)
            $table->text('description')->nullable(); // বিবরণ (ঐচ্ছিক)
            $table->timestamps(); // created_at এবং updated_at কলাম
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
