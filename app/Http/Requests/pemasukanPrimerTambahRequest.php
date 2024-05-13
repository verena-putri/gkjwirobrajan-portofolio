<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class pemasukanPrimerTambahRequest extends FormRequest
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
            'id_komisi',
            'status'=>['required'],
            'id_MA',
            'tahun'=>['required'],
            
        ];
    }
    public function messages()
    {
        return [
            // 'jenis_pemasukan.required' => 'Jenis Pemasukan harus diisi.',
            // 'id_komisi.required' => 'Nama Komisi harus diisi.',
            // 'id_MA'=>'Mata Anggaran Salah',
            'tahun.required'=>'Tahun Anggaran Harus di isi',
            'status.required'=>'Status Harus Diisi',
        ];
    }

}
