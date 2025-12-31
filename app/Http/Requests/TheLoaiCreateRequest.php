<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TheLoaiCreateRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'ten_the_loai'      =>'required|min:3|max:100',
            'slug_the_loai'     =>'required|unique:the_loais,slug_the_loai|min:4|max:200',
            'tinh_trang'        =>'required|boolean',
        ];
    }
    public function messages(): array
    {
        return [
            'ten_the_loai.required'      => 'Tên thể loại là bắt buộc.',
            'ten_the_loai.min'           => 'Tên thể loại phải có ít nhất 3 ký tự.',
            'ten_the_loai.max'           => 'Tên thể loại không được vượt quá 100 ký tự.',
            'slug_the_loai.required'     => 'Slug thể loại là bắt buộc.',
            'slug_the_loai.unique'       => 'Slug thể loại đã tồn tại, vui lòng chọn slug khác.',
            'slug_the_loai.min'          => 'Slug thể loại phải có ít nhất 3 kí tự.',
            'slug_the_loai.max'          => 'Slug thể loại tối đa 200 kí tự.',
            'tinh_trang.required'        => 'Tình trạng là bắt buộc.',
            'tinh_trang.boolean'         => 'Tình trạng phải là giá trị boolean.',
        ];
    }
}
