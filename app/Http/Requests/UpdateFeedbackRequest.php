<?php

namespace App\Http\Requests;

use App\Rules\ControllerIsAllowedToControlOnline;
use App\Services\AtcActivityService;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFeedbackRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $feedback = $this->route('feedback');

        return $feedback !== null && (bool) $this->user()?->can('update', $feedback);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(AtcActivityService $atcActivityService): array
    {
        return [
            'position' => 'nullable|exists:positions,callsign',
            'controller' => [
                'bail',
                'nullable',
                'numeric',
                'exists:users,id',
                Rule::when($this->namesAnotherController(), [new ControllerIsAllowedToControlOnline($atcActivityService)]),
            ],
            'area' => [
                'nullable',
                'exists:areas,id',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (filled($value) && $this->filled('position')) {
                        $fail('An explicit area cannot be set when a position is selected.');
                    }
                },
            ],
        ];
    }

    /**
     * Whether the request names a different controller than the feedback
     * already does. Feedback may keep naming a controller who has since
     * stopped being allowed to control online.
     */
    private function namesAnotherController(): bool
    {
        $controller = $this->input('controller');

        if (! is_int($controller) && ! is_string($controller)) {
            return true;
        }

        return (string) $controller !== (string) $this->route('feedback')->reference_user_id;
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
