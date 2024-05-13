<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class pemasukanSekunderTambahRequest extends FormRequest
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
            'id_pemasukan_primer' => ['required'],
            'rabg',
            'rabg_perubahan',
            'asal_dana'=>['required']

        ];
    }
    public function messages()
    {
        return [
         
            
            'asal_dana.required'=>'Asal Dana Harus di isi'
        ];
    }
}
