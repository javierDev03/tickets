<?php

namespace App\Http\Api\V1\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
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
            'data' => ['required', 'array'],
            'data.attributes' => ['required', 'array'],
            'data.attributes.title' => ['required', 'string'],
            'data.attributes.description' => ['required', 'string'],
            'data.attributes.status' => ['required', 'string', 'in:A,C,H,X'],
            'data.relationships.author.data.id' => ['required', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'data.required' => 'The data field is required.',
            'data.attributes.required' => 'The attributes field is required within data.',
            'data.attributes.title.required' => 'The title field is required within attributes.',
            'data.attributes.description.required' => 'The description field is required within attributes.',
            'data.attributes.status.required' => 'The status field is required within attributes.',
            'data.attributes.status.in' => 'The status field must be one of the following values: A, C, H, X.',
            'data.relationships.author.data.id.required' => 'The author ID is required within relationships.',
        ];
    }
}
