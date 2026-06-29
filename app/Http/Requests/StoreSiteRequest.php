<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSiteRequest extends FormRequest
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
                'max:100',
                'unique:sites,kode_site',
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
                'unique:sites,domain',
            ],

            'status' => [
                'nullable',
                'string',
                'max:50',
            ],

            'username' => [
                'required',
                'string',
                'max:100',
                'unique:users,username',
            ],

            'password' => [
                'required',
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
