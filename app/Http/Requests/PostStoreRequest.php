<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:64'],
            'content' => ['required', 'string', 'min:10'],
            'user_id' => ['required', 'exists:users,id'],
            'image_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,txt|max:2048'
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The post title is required.',
            'title.string' => 'The post title must be a valid text.',
            'title.max' => 'The post title must not exceed 5 characters.',
            'content.required' => 'The post content is required.',
            'content.min' => 'The post content must be at least 10 characters long.',
            'user_id.required' => 'The user ID is required.',
            'user_id.exists' => 'The specified user does not exist in our records.'
        ];
    }
}
