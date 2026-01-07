<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreChapterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'mentor';
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'required|integer|min:1',
            'duration' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Chapter title is required',
            'order.required' => 'Chapter order is required',
            'order.min' => 'Order must be at least 1',
            'duration.required' => 'Duration is required',
            'duration.min' => 'Duration must be at least 1 minute',
        ];
    }
}