<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlertRuleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'source_type' => 'required|in:github,stripe,monitoring,custom',
            'event_type' => 'required|string|max:255',
            'conditions' => 'nullable|array',
            'action' => 'required|in:notify,escalate,digest',
            'priority' => 'required|in:low,medium,high,critical',
            'is_active' => 'required|boolean',
        ];
    }
}
