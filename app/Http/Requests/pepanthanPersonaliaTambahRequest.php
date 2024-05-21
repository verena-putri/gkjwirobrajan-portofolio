<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class pepanthanPersonaliaTambahRequest extends FormRequest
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
            'nama_personalia' => ['required'],
            'jabatan' => ['required'],
            'id_pepanthan' =>['required'],
            'tahun_mulai_jabatan'=>['required'],
            'tahun_akhir_jabatan' => $this->input('disableYear') ? '' : 'required', 
        ];
    }
    public function messages()
    {
        return [
            'nama_personalia.required' => 'Nama anggota harus diisi.',
            'jabatan.required' => 'Jenis Keanggotaan harus diisi.',
            'id_pepanthan.required' => 'Nama Komisi harus diisi!',
            'tahun_mulai_jabatan.required'=>'Tahun mulai jabatan harus diisi',
            'tahun_akhir_jabatan.required'=>'Tahun akhir jabatan harus diisi'

        ];
    }
}
