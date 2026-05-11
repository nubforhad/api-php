<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // আপডেটের সময় slug ইউনিক চেক করতে হবে, কিন্তু নিজের slug বাদ দিতে হবে
        return [
            'name' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:categories,slug,' . $this->category->id,
            'description' => 'nullable|string',
        ];
    }
}
