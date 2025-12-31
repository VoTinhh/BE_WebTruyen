<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NhanVienCreateRquest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'email'     => 'required|email|max:255|unique:nhan_viens,email',
            'password'  => 'required',
            'ho_va_ten' => 'required|min:5|max:40',
            'is_block'  => 'required|boolean'
        ];
    }
    public function messages()
    {
        return [

            'email.required' => 'Email không được để trống',
            'email.unique' => 'Email không tồn tại',
            'email.email' => 'Email không đúng định dạng',
            'password.required' => 'Mật khẩu không được để trống',
            'ho_va_ten.required' => 'Họ Và Tên không được để trống',
            'ho_va_ten.min' => 'Họ Và Tên ít nhất 5 ký tự',
            'ho_va_ten.max' => 'Họ Và Tên không quá 40 ký tự',
            'is_block.required'  => 'is_block không được để trống',
            'is_block.boolean'  => 'Trường "is_block" phải là giá trị đúng/sai (boolean).'

        ];
    }
}
