<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteTheLoaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'id'    =>'required|exists:the_loais,id',
        ];
    }
    public function messages()
    {
        return  [
            'id.required'        =>'Không tìm thấy thể loại',
            'id.exists'          =>'Thể Loại không tồn tại!',
        ];
    }
}
