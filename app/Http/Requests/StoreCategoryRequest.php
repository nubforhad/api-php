<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Form Request - ডাটা ভ্যালিডেশনের জন্য আলাদা ক্লাস
// এটি Controller কে পরিষ্কার রাখে এবং ভ্যালিডেশন লজিক আলাদা করে
class StoreCategoryRequest extends FormRequest
{
    // authorize() - কে এই রিকোয়েস্ট করতে পারবে তা নির্ধারণ করে
    public function authorize(): bool
    {
        return true; // true মানে সবাই পারবে (auth middleware দিয়ে কন্ট্রোল করব)
    }

    // rules() - ভ্যালিডেশন নিয়ম
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255', // নাম আবশ্যক, স্ট্রিং, সর্বোচ্চ ২৫৫ অক্ষর
            'slug' => 'required|string|unique:categories,slug|max:255', // ইউনিক slug
            'description' => 'nullable|string', // বিবরণ ঐচ্ছিক
        ];
    }
}
