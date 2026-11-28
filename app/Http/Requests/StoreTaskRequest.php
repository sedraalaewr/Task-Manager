<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreTaskRequest extends FormRequest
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
           'title'=>'required|string|max:40',
            'description'=>'nullable|string',
            'priority'=>'required|in:high,medium,low'
        ];
    }
    #[Override]
    public function messages()
    {
        return [
           'title.required'=>'يجب ادخال عنوان المهمة',
           'title.string'=>'يجب ان يكون العنوان نصا ',
           'title.max'=>' يجب ان يكون العنوان اقل من 40 حرف'
        ];
    }
}
