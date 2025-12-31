<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChuongCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'id_truyen'     => 'required',
            'ten_chuong'    => 'required|min:4|max:20',
            'slug_chuong'   => 'required|min:4|max:200|unique:chuongs,slug_chuong,' . $this->id . 'id,',
            'tinh_trang'    => 'required|boolean',
        ];
    }
    public function messages(): array
    {
        return [
            'id_truyen.required'     => 'Trường "id_truyen" là bắt buộc.',
            'ten_chuong.required'    => 'Trường "ten_chuong" là bắt buộc.',
            'ten_chuong.min'         => 'Trường "ten_chuong" phải có ít nhất 4 ký tự.',
            'ten_chuong.max'         => 'Trường "ten_chuong" không được vượt quá 20 ký tự.',
            'slug_chuong.required'   => 'Trường "slug_chuong" là bắt buộc.',
            'slug_chuong.min'        => 'Trường "slug_chuong" phải có ít nhất 4 ký tự.',
            'slug_chuong.max'        => 'Trường "slug_chuong" không được vượt quá 200 ký tự.',
            'slug_chuong.unique'     => 'Slug "slug_chuong" đã tồn tại, vui lòng chọn một giá trị khác.',
            'tinh_trang.required'    => 'Trường "tinh_trang" là bắt buộc.',
            'tinh_trang.boolean'     => 'Trường "tinh_trang" phải là giá trị đúng/sai (boolean).',
        ];
    }
}
