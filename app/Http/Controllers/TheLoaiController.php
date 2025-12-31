<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteTheLoaiRequest;
use App\Http\Requests\TheLoaiCreateRequest;
use App\Http\Requests\UpdateTheLoaiRequest;
use App\Models\TheLoai;
use Illuminate\Http\Request;

class TheLoaiController extends Controller
{
    public function store(TheLoaiCreateRequest $request)
    {
        TheLoai::create([
            'ten_the_loai'      =>$request->ten_the_loai,
            'slug_the_loai'     =>$request->slug_the_loai,
            'tinh_trang'        =>$request->tinh_trang,
        ]);
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã thêm thể loại ' . $request->ten_the_loai . ' thành công!'
        ]);
    }
    public function getdata(){
        $data = TheLoai::get();
        return response()->json([
            'data'  =>$data
        ]);
    }
    public function destroy(DeleteTheLoaiRequest $request)
    {
        TheLoai::where('id',$request->id)->delete();
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã xóa thể loại ' . $request->ten_the_loai . ' thành công!'
        ]);
    }
    public function update(UpdateTheLoaiRequest $request)
    {
        TheLoai::where('id', $request->id)->update([
            'ten_the_loai'      =>$request->ten_the_loai,
            'slug_the_loai'     =>$request->slug_the_loai,
            'tinh_trang'        =>$request->tinh_trang,
        ]);
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã cập nhật thể loại ' . $request->ten_the_loai . ' thành công!'
        ]);
    }
    public function changeStatus(Request $request)
    {
        $the_loai = TheLoai::where('id', $request->id)->first();

        if($the_loai->tinh_trang == 1)
        {
            $the_loai->tinh_trang=0;
            $the_loai->save();
        } else{
            $the_loai->tinh_trang=1;
            $the_loai->save();
        }
        return response()->json([
            'status'    =>  true,
            'message'   =>  'Bạn đã cập nhật tình trạng  ' . $request->ten_the_loai . ' thành công'
        ]);
    }
}
