<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadRequest extends FormRequest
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
            'full_name'    => 'required|string|max:255',
            'source_id'    => 'required',
            'status_id'    => 'required',
            'agent_id'     => 'required',
            'phone_number' => 'required|min:10|max:15',
            'company_name' => 'required|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'full_name.required' => 'Full Name is required',
            'source_id.required' => 'Source is required',
            'status_id.required' => 'Status is required',
            'agent_id.required'  => 'Assigned To is required',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->first();

        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => $errors
        ], 422));
    }
}
