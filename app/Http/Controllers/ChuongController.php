<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChuongCreateRequest;
use App\Http\Requests\ChuongDeleteRequest;
use App\Http\Requests\ChuongUpdateRequest;
use App\Models\ChiTietChuong;
use App\Models\Chuong;
use Illuminate\Http\Request;

class ChuongController extends Controller
{
    public function getDataOpenAnh(Request $request)
    {
        $data = ChiTietChuong::where('id_chuong', $request->id)->get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function getDataOpen(Request $request)
    {
        $data = Chuong::where('id_truyen', $request->id)->where('tinh_trang', 1)->get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function store(ChuongCreateRequest $request)
    {
        Chuong::create([
            'id_truyen'       => $request->id_truyen,
            'ten_chuong'      => $request->ten_chuong,
            'slug_chuong'     => $request->slug_chuong,
            'tinh_trang'      => $request->tinh_trang,
        ]);
        return response()->json([
            'status'    => 1,
            'message'   => 'Đã tạo mới chương ' . $request->ten_chuong . ' thành công!'
        ]);
    }
    public function getdata()
    {
        $data = Chuong::join('truyens', 'chuongs.id_truyen', 'truyens.id')
                        ->select('chuongs.id as id_truyen','chuongs.ten_chuong','chuongs.id','chuongs.slug_chuong','chuongs.tinh_trang','truyens.ten_truyen')
                        ->get();
        return response()->json([
            'data_chuong'  => $data
        ]);
    }
    public function update(ChuongUpdateRequest $request)
    {
        Chuong::where('id', $request->id)->update([
            'id_truyen'       => $request->id_truyen,
            'ten_chuong'      => $request->ten_chuong,
            'slug_chuong'     => $request->slug_chuong,
            'tinh_trang'      => $request->tinh_trang,
        ]);
        return response()->json([
            'status'    => 1,
            'message'   => 'Đã cập nhật chương ' . $request->ten_chuong . ' thành công!'
        ]);
    }
    public function destroy(ChuongDeleteRequest $request)
    {
        Chuong::where('id', $request->id)->delete();
        return response()->json([
            'status'    => 1,
            'message'   => 'Đã xóa chương ' . $request->ten_chuong . ' thành công!'
        ]);
    }
    public function changeStatus(Request $request)
    {
        $chuong = Chuong::where('id', $request->id)->first();
        if ($chuong->tinh_trang == 1) {
            $chuong->tinh_trang = 0;
            $chuong->save();
        } else {
            $chuong->tinh_trang = 1;
            $chuong->save();
        }
        return response()->json([
            'status'    => 1,
            'message'   => 'Đã đổi trạng thái chương' . $request->ten_chuong . ' thành công!'
        ]);
    }

}
