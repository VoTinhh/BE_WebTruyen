<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteTruyenRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'id'    =>'required|exists:truyens,id',
            
        ];
    }
    public function messages()
    {
        return  [
            'id.required'        =>'Không tìm thấy truyện',
            'id.exists'          =>'Truyện không tồn tại!',
        ];
    }
}
