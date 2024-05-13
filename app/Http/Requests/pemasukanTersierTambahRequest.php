<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class pemasukanTersierTambahRequest extends FormRequest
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
            'jumlah'=>['required'],
            'tanggal_transaksi'=>['required'],
            'tanggal_entry'=>['required'],
            'penyerah'=>['required'],
            'penerima'=>['required'],
            'person_entry'=>['required'],
            'keterangan'=>['required']
        ];
    }
    public function messages(){
        return [
            'jumlah.required' => 'Jumlah harus diisi',
            'tanggal_transaksi.required'=>'Tanggal Transaksi harus diisi',
            'penyerah.required'=>'Penyerah Harus diisi',
            'penerima.required'=>'Penerima Dana Harus diisi',
            'keterangan.required'=>'Keterangan Harus diisi'
        ];
    }
}
