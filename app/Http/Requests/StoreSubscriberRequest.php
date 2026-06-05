<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriberRequest extends FormRequest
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
            'email' => 'required|email|max:255',
            'external_id' => 'nullable|string|max:255',
            'name' => 'nullable|string|max:255',
            'metadata' => 'nullable|array',
        ];
    }
}
