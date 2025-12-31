<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NhanVienUpdateRquest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
{
    return [
        'id'           => 'required|exists:nhan_viens,id',
        'email'        => 'required|email|max:255|unique:nhan_viens,email,' . $this->id,
        'password'     => 'required',
        'ho_va_ten'    => 'required|min:5|max:40',
        'is_block'     => 'required|boolean'
    ];
}

public function messages()
{
    return [
        'id.required'           => 'ID nhân viên không được để trống.',
        'id.exists'             => 'Nhân viên không tồn tại.',
        'email.required'        => 'Email không được để trống.',
        'email.unique'          => 'Email đã tồn tại.',
        'email.email'           => 'Email không đúng định dạng.',
        'password.required'     => 'Mật khẩu không được để trống.',
        'ho_va_ten.required'    => 'Họ và tên không được để trống.',
        'ho_va_ten.min'         => 'Họ và tên phải có ít nhất 5 ký tự.',
        'ho_va_ten.max'         => 'Họ và tên không được vượt quá 40 ký tự.',
        'is_block.required'     => 'Trường "is_block" không được để trống.',
        'is_block.boolean'      => 'Trường "is_block" phải là giá trị đúng hoặc sai (boolean).'
    ];
}

}
