<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class komisiTambahRequest extends FormRequest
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
            'nama_komisi' => ['required', 'unique:komisis'],
            'id_bidang' =>['required'],
            'id_golongan'=>[''],
            'detail_tugas'=>[''],
            'visi_misi'=>[''],
            
        ];
    }

    public function messages()
    {
        return [
            'nama_komisi.required' => 'Nama Komisi harus diisi.',
            'id_bidang.required' => 'Nama Bidang harus diisi.',
            'nama_komisi.unique' => 'Nama sudah ada!',
            
        ];
    }
}
