<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'mentor';
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'video_url' => 'nullable|url',
            'order' => 'required|integer|min:1',
            'duration' => 'required|integer|min:1',
            'is_free' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Lesson title is required',
            'content.required' => 'Lesson content is required',
            'video_url.url' => 'Please provide a valid video URL',
            'order.required' => 'Lesson order is required',
            'order.min' => 'Order must be at least 1',
            'duration.required' => 'Duration is required',
            'duration.min' => 'Duration must be at least 1 minute',
        ];
    }
}