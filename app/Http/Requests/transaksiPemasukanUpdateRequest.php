<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class transaksiPemasukanUpdateRequest extends FormRequest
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
            'id_pemasukan_sekunder' => ['required'],
            'jumlah',
            'keterangan'=>['required'],
            'tanggal_transaksi'=>['required'],
            'penerima'=>['required'],
            'penyerah'=>['required']

        ];
    }
  
}
