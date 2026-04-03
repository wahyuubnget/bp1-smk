<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuruRequest extends FormRequest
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
            'nip' => 'required|unique:gurus,nip,'. optional($this->guru)->id,
            'nama' => 'required',
            'email' => 'required|unique:gurus,email,'. optional($this->guru)->id,
            'password' => Rule::requiredIf(request()->routeIs('gurus.store')),
            'mapel' => 'required|array',
            'kelas' => 'required|array'
        ];
    }
}
