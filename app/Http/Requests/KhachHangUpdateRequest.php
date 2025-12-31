<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhachHangUpdateRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'                => 'required|exists:khach_hangs,id',
            'ho_va_ten'         => 'required|min:4|max:50',
            'email'             => 'required|email|unique:khach_hangs,email,'. $this->id. 'id,',

        ];
    }
    public function messages(): array
    {
        return [
            'id.required'           => 'ID là bắt buộc.',
            'id.exists'             => 'ID không tồn tại trong cơ sở dữ liệu.',

            'ho_va_ten.required'    => 'Họ và tên là bắt buộc.',
            'ho_va_ten.min'         => 'Họ và tên phải có ít nhất 4 ký tự.',
            'ho_va_ten.max'         => 'Họ và tên không được vượt quá 50 ký tự.',

            'email.required'            => 'Email không được để trống.',
            'email.email'               => 'Email không đúng định dạng.',
            'email.unique'              => 'Email đã tồn tại, vui lòng chọn email khác.',
        ];
    }
}
