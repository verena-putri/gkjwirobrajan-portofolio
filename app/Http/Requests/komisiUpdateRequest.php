<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class komisiUpdateRequest extends FormRequest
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
            'nama_komisi'=>['required'],
            'id_bidang'=>['required'],
            'id_golongan'=>['required'],
            'detail_tugas'=>['required'],
            'visi_misi'=>['required'],
          
        ];
    }
    public function messages()
    {
        return [
            'nama_komisi.required'=>'Nama Komisi Salah',
            'id_bidang.required'=>'Nama Bidang Salah',
            'id_golongan.required'=>'Nama Golongan Salah',
            'detail_tugas.required'=>'Detail Tugas Salah',
            'visi_misi.required'=>'Visi Misi tidak boleh KOSONG!!!'
        ];
    }
}
