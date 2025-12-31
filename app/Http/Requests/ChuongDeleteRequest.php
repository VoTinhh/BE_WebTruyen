<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChuongDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'id'                 =>'required|exists:chuongs,id',
        ];
    }
    public function messages()
    {
        return  [
            'id.required'        =>'Không tìm thấy chương',
            'id.exists'          =>'Chương không tồn tại!',
        ];
    }
}
