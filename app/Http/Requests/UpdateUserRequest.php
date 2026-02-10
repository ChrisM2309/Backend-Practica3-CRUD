<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
        // comportamiento segun si es patch or put
        $isPut = $this->isMethod('put');
        $requiredRule = $isPut ? 'required' : 'sometimes';

        return [
            'name' => [$requiredRule, 'string', 'max:255'],
            'lastname' => [$requiredRule, 'string', 'max:255'],
            'username' => [$requiredRule, 'string', 'max:255', Rule::unique('users','username')->ignore($this->route('user')->id)],
            'email' => [$requiredRule, 'email', Rule::unique('users','email')->ignore($this->route('user')->id)],
            'hiring_date' => [$isPut ? 'nullable' : 'sometimes', 'nullable', 'date'],
            'dui'=> [$requiredRule, 'string','regex:/^\d{8}-\d$/', Rule::unique('users','dui')->ignore($this->route('user')->id)],
            'phone_number' => [$requiredRule, 'nullable', 'string', 'regex:/^\+?[0-9+\-\s()]{7,20}$/'],
            'birth_date' => [$requiredRule, 'date', 'before:today']
        ];
    }
}
