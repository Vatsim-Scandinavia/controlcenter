<?php

namespace App\Http\Requests;

use App\Rules\ControllerIsAllowedToControlOnline;
use Illuminate\Foundation\Http\FormRequest;

class StoreFeedbackRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'position' => 'nullable|exists:positions,callsign',
            'controller' => [
                'nullable',
                'numeric',
                'exists:users,id',
                new ControllerIsAllowedToControlOnline(),
            ],
            'feedback' => 'required|string|max:16000',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'controller.numeric' => 'The controller field must be a valid VATSIM CID (numeric).',
            'controller.exists' => 'A controller with this CID was not found.',
            'position.exists' => 'The position does not exist.',
        ];
    }
}
