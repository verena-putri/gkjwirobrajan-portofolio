<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class evaluasiTambahRequest extends FormRequest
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
            'id_komisi' =>['required'],
            'hasil_evaluasi'=>['required'],
            'tahun'=>['required']
        ];
    }

    public function messages()
    {
        return [
            'id_komisi.required' => 'Nama komisi harus diisi.',
            'hasil_evaluasi.required' => 'Hasil Evaluasi harus diisi.',
            'tahun.required' => 'Tahun Evaluasi harus diisi!',

        ];

    }
}
