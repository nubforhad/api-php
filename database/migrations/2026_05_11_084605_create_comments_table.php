<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// comments টেবিল - পোস্টে কমেন্ট সংরক্ষণের জন্য
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // কে কমেন্ট করেছে
            $table->foreignId('post_id')->constrained()->onDelete('cascade'); // কোন পোস্টে কমেন্ট
            $table->text('body'); // কমেন্টের বিষয়বস্তু
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
