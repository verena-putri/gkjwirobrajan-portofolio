<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class pepanthanRencanaRealisasiTambahRequest extends FormRequest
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
            'nama_kegiatan' => ['required'],
            'waktu' =>['required'],
            'keterangan'=>['required'],
            'tahun'=>['required'],

        ];
    }
    public function messages()
    {
        return [
            'id_pepanthan.required' => 'Nama Pepanthan harus diisi.',
            'nama_kegiatan.required' => 'Nama Kegiatan harus diisi.',
            'waktu.required' => 'Waktu harus diisi!',
            'keterangan.required'=>'Keterangan harus diisi',
            'tahun.required'=>'Tahun   harus diisi'

        ];
    }
}
