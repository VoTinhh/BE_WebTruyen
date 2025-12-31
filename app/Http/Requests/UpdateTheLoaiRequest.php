<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTheLoaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'id'                =>'required|exists:the_loais,id',
            'ten_the_loai'      =>'required|min:3|max:100',
            'slug_the_loai'     => 'required|min:4|unique:the_loais,slug_the_loai,'. $this->id. 'id,',
            'tinh_trang'        =>'required|boolean',
        ];
    }
    public function messages()
    {
        return  [
            'id.required'                =>'Không tìm thấy thể loại',
            'id.exists'                  =>'Thể Loại không tồn tại!',
            'ten_the_loai.required'      => 'Tên thể loại là bắt buộc.',
            'ten_the_loai.min'           => 'Tên thể loại phải có ít nhất 3 ký tự.',
            'ten_the_loai.max'           => 'Tên thể loại không được vượt quá 100 ký tự.',
            'slug_the_loai.required'     => 'Slug thể loại là bắt buộc.',
            'slug_the_loai.unique'       => 'Slug thể loại đã tồn tại, vui lòng chọn slug khác.',
            'slug_the_loai.min'          => 'Slug thể loại phải có ít nhất 3 kí tự.',
            'tinh_trang.required'        => 'Tình trạng là bắt buộc.',
            'tinh_trang.boolean'         => 'Tình trạng phải là giá trị boolean.',
        ];
    }
}
