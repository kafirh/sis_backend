<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteRequest extends FormRequest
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
            'nama_site' => [
                'required',
                'string',
                'max:255',
            ],

            'kode_site' => [
                'required',
                'string',
                Rule::unique('sites', 'kode_site')->ignore($this->site),
            ],

            'area' => [
                'nullable',
                'string',
                'max:255',
            ],

            'alamat' => [
                'nullable',
                'string',
            ],

            'domain' => [
                'nullable',
                'url',
                Rule::unique('sites', 'domain')->ignore($this->site),
            ],

            'status' => [
                'nullable',
                'string',
                'max:50',
            ],

            'username' => [
                'required',
                'string',
                Rule::unique('users', 'username')
                    ->ignore($this->route('site')->super_site_id),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
            ],

            'manager_security_id' => [
                'nullable',
                'exists:users,id',
            ],
        ];
    }
}
