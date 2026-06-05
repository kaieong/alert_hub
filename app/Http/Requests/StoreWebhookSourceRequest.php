<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWebhookSourceRequest extends FormRequest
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
            'source_key' => 'required|string|max:255',
            'source_type' => 'required|in:github,stripe,monitoring,custom',
            'name' => 'required|string|max:255',
            'signing_secret' => 'nullable|string',
            'event_mappings' => 'nullable|array',
            'is_active' => 'boolean',
        ];
    }
}
