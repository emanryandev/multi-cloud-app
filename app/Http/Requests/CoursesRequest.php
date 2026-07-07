<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class CoursesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'course_name'=>'required|string|max:255',
            'course_link'=>'required|url',
            'status'=>'required|in:Not Started,In Progress,Done',
            'description'=>'nullable|max:300'
        ];
    }
    #[Override]
    public function messages(): array
    {
        return [
            'course_name.required'=>'Course Name Required',
            'course_name.max'=>'Course Name Is Too Long , Max 255 Character',
            'course_link.required'=>'Course Link Required',
            'course_link.url'=>'You must enter a valid web link.',
            'status.required'=>'Status Required',
            'status.in'=>'The Option Your Selected Is Invalid, Please Choose One The Permitted Options.'
        ];
    }
}
