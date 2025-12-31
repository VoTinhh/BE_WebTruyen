<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTruyenRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'id'                => 'required|exists:truyens,id',
            'id_the_loai'       => 'required',
            'ten_truyen'        => 'required|min:4|max:100',
            'slug_truyen'       => 'required|min:4|max:200|unique:truyens,slug_truyen,' . $this->id . 'id,',
            'hinh_anh'          => 'required',
            'tac_gia'           => 'required|min:2|max:100',
            'mo_ta'             => 'required|min:5',
            'nam_phat_hanh'     => 'required|numeric|min:1000|max:9999',
            'tinh_trang'        => 'required|boolean',
        ];
    }
    public function messages()
    {
        return  [
            'id.required'                => 'Không tìm thấy truyện',
            'id.exists'                  => 'Truyện không tồn tại!',
            'id_the_loai.required'       => 'ID thể loại là bắt buộc.',
            'ten_truyen.required'        => 'Tên truyện là bắt buộc.',
            'ten_truyen.min'             => 'Tên truyện phải có ít nhất 4 ký tự.',
            'ten_truyen.max'             => 'Tên truyện không được vượt quá 100 ký tự.',
            'slug_truyen.required'       => 'Slug truyện là bắt buộc.',
            'slug_truyen.min'            => 'Slug truyện phải có ít nhất 4 ký tự.',
            'slug_truyen.max'            => 'Slug truyện không được vượt quá 200 ký tự.',
            'slug_truyen.unique'         => 'Slug truyện đã tồn tại, vui lòng chọn slug khác.',
            'hinh_anh.required'          => 'Hình ảnh là bắt buộc.',
            'tac_gia.required'           => 'Tác giả là bắt buộc.',
            'tac_gia.min'                => 'Tác giả phải có ít nhất 2 ký tự.',
            'tac_gia.max'                => 'Tác giả không được vượt quá 100 ký tự.',
            'mo_ta.required'             => 'Mô tả là bắt buộc.',
            'mo_ta.min'                  => 'Mô tả phải có ít nhất 5 ký tự.',
            'nam_phat_hanh.required'     => 'Vui lòng nhập năm phát hành.',
            'nam_phat_hanh.numeric'      => 'Năm phát hành phải là một số hợp lệ.',
            'nam_phat_hanh.min'          => 'Năm phát hành phải lớn hơn hoặc bằng 1000.',
            'nam_phat_hanh.max'          => 'Năm phát hành phải nhỏ hơn hoặc bằng 9999.',
            'tinh_trang.required'        => 'Tình trạng là bắt buộc.',
            'tinh_trang.boolean'         => 'Tình trạng phải là giá trị boolean.',
        ];
    }
}
