<?php

namespace App\Http\Controllers;

use App\Models\ChiTietChuong;
use App\Models\Chuong;
use Illuminate\Http\Request;

class ChiTietChuongController extends Controller
{
    public function store(Request $request)
    {
        $check = ChiTietChuong::where('id_chuong',$request->id)
                                ->where('thu_tu',$request->thu_tu)
                                ->first();
        if($check){
            return response()->json([
                'status'    => 0,
                'message'   => 'Thứ tự này trong ' .$request->ten_chuong. ' của truyện '.$request->ten_truyen.' đã tồn tại.'
            ]);
        }
        ChiTietChuong::create([
            'id_chuong'         =>$request->id,
            'link_hinh_anh'     =>$request->link_hinh_anh,
            'thu_tu'            =>$request->thu_tu,
        ]);
        return response()->json([
            'status'    => 1,
            'message'   => 'Đã thêm mới ' .$request->ten_chuong. ' của truyện '.$request->ten_truyen.' thành công.'
        ]);
    }
    public function getdata(Request $request)
    {
        $data = ChiTietChuong::where('id_chuong',$request->id)
                                ->orderBy('thu_tu')
                                ->get();
        return response()->json([
            'data' => $data
        ]);
    }
}
