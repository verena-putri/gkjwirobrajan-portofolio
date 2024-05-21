<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class pepanthanEvaluasiUpdateRequest extends FormRequest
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
            'id_pepanthan' => ['required'],
            'hasil_evaluasi' => ['required'],
            'tahun_evaluasi' =>['required']
 
        ];
    }
    public function messages()
    {
        return [
            'id_pepanthan.required' => 'Nama Pepathan harus diisi.',
            'hasil_evaluasi.required' => 'Hasil Evaluasi harus diisi.',
            'tahun_evaluasi.required' => 'Tahun Evaluasi harus diisi!'

        ];
    }
}
