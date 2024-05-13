<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class evaluasiUpdateRequest extends FormRequest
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
            'id_komisi'=>['required'],
            'hasil_evaluasi'=>['required'],
            'tahun'=>['required']
        ];

    }

    public function messages()
    {
        return [
            'id_komisi.required' => 'Nama komisi TIDAK BOLEH KOSONG!!!.',
            'hasil_evaluasi.required' => 'Hasil Evaluasi TIDAK BOLEH KOSONG!!!',
            'tahun.required' => 'Tahun Evaluasi TIDAK BOLEH KOSONG!!!',

        ];

    }
}
