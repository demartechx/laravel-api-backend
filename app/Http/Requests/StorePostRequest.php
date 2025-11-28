<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
    
            "title" => 'required|string|min:2',
            "body" => ['required', 'string', 'min:2'],
            // "tags" => 'array',
            // "tags.*" => 'string|min:2'
    
        ];
    }

    //set validation messages
    public function messages(): array
    {
        return [
            'title.required' => 'A title is required',
            'title.string' => 'The title must be a string.',
            'title.min' => 'The title must be at least :min characters.',
            'body.required' => 'A body is required',
            'body.min' => 'The body must be at least :min characters.'
        ];
    }
}
