<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class kodeUpdateRequest extends FormRequest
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
            
            'kode_anggaran'=>['required'],
            'nama_anggaran'=>['required'],
            'id_golongan'=>['required'],
            'tahun_kode'=>['required']
            
        ];
      
    }
    public function messages(){
        return[
            'kode_anggaran.required'=>'Kode Anggaran Harus',
            'nama_anggaran.required'=>'Nama Anggaran Harus Ada',
            'id_golongan.required'=>'Nama Golongan Harus Ada',
            'tahun_kode.required'=>'Tahun Kode Harus Ada'

        ];
        

    }
}
