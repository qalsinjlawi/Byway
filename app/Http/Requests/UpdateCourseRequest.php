<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'mentor';
    }

    public function rules(): array
    {
        $courseId = $this->route('course')->id;
        
        return [
            'title' => 'required|string|max:255|unique:courses,title,' . $courseId,
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'level' => 'required|in:beginner,intermediate,advanced',
            'duration' => 'required|integer|min:1',
            'status' => 'required|in:draft,published',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Course title is required',
            'title.unique' => 'This course title already exists',
            'description.required' => 'Course description is required',
            'price.required' => 'Course price is required',
            'price.numeric' => 'Price must be a number',
            'discount_price.lt' => 'Discount price must be less than regular price',
            'category_id.required' => 'Please select a category',
            'category_id.exists' => 'Selected category does not exist',
            'image.image' => 'File must be an image',
            'image.max' => 'Image size must not exceed 2MB',
            'level.required' => 'Please select a course level',
            'level.in' => 'Invalid course level',
            'duration.required' => 'Course duration is required',
            'duration.min' => 'Duration must be at least 1 hour',
            'status.required' => 'Please select course status',
        ];
    }
}