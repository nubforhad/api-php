<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id', // ক্যাটাগরি থাকতে হবে ডাটাবেসে
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:posts,slug|max:255',
            'body' => 'required|string',
            'image' => 'nullable|string',
            'status' => 'in:draft,published', // শুধুমাত্র draft বা published হতে পারবে
        ];
    }
}
