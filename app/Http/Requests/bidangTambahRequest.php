<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class bidangTambahRequest extends FormRequest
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
            'nama_bidang' => ['required', 'unique:bidangs'],
            'detail_tugas' =>['required']
        ];
    }

    public function messages()
    {
        return [
            'nama_bidang.required' => 'Nama Bidang harus diisi.',
            'detail_tugas.required' => 'Detail Tugas harus diisi',
            'nama_bidang.unique'=>'Nama Bidang Sudah Ada' 
        ];
    }
}
