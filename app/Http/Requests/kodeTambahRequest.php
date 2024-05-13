<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class kodeTambahRequest extends FormRequest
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
            'kode_anggaran' => ['required', 'unique:kodeanggarans'],
            'nama_anggaran' =>['required'],
            'id_golongan'=>['required'],
            'tahun_kode'=>['required']
        ];
    }

    public function messages()
    {
        return [
            'kode_anggaran.required' => 'Kode Anggaran harus diisi.',
            'nama_anggaran.required' => 'Nama Anggaran harus diisi.',
            'id_golongan.required' => 'Nama Golongan harus ada!',
            'tahun_kode.required'=>'Kode Tahun harus diisi'

        ];
    }


}
