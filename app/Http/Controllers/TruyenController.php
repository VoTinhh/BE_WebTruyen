<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteTruyenRequest;
use App\Http\Requests\TruyenCreateRequest;
use App\Http\Requests\UpdateTruyenRequest;
use App\Models\Truyen;
use Illuminate\Http\Request;

class TruyenController extends Controller
{
    
    public function getDataOpen()
    {
        $data = Truyen::where('tinh_trang', 1)->get();
        return response()->json([
            'data' => $data
        ]);
    }
    public function changeStatus(Request $request)
    {
        $truyen = Truyen::where('id', $request->id)->first();
        if($truyen->tinh_trang == 1)
        {
            $truyen->tinh_trang=0;
            $truyen->save();
        } else {
            $truyen->tinh_trang=1;
            $truyen->save();
        }
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã đổi trạng thái thể loại ' . $request->ten_truyen . ' thành công!'
        ]);
    }
    public function store(TruyenCreateRequest $request)
    {
        Truyen::create([
            'id_the_loai'       =>$request->id_the_loai,
            'ten_truyen'        =>$request->ten_truyen,
            'slug_truyen'       =>$request->slug_truyen,
            'hinh_anh'          =>$request->hinh_anh,
            'tac_gia'           =>$request->tac_gia,
            'mo_ta'             =>$request->mo_ta,
            'nam_phat_hanh'     =>$request->nam_phat_hanh,
            'tinh_trang'        =>$request->tinh_trang,
        ]);
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã thêm thể loại ' . $request->ten_truyen . ' thành công!'
        ]);
    }
    public function getdata(){
        $data = Truyen::get();
        return response()->json([
            'data'  =>$data
        ]);
    }
    public function destroy(DeleteTruyenRequest $request)
    {
        Truyen::where('id',$request->id)->delete();
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã xóa thể loại ' . $request->ten_truyen . ' thành công!'
        ]);
    }
    public function update(UpdateTruyenRequest $request)
    {
        Truyen::where('id',$request->id)->update([
            'id_the_loai'       =>$request->id_the_loai,
            'ten_truyen'        =>$request->ten_truyen,
            'slug_truyen'       =>$request->slug_truyen,
            'hinh_anh'          =>$request->hinh_anh,
            'tac_gia'           =>$request->tac_gia,
            'mo_ta'             =>$request->mo_ta,
            'nam_phat_hanh'     =>$request->nam_phat_hanh,
            'tinh_trang'        =>$request->tinh_trang,
        ]);
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã cập nhật thể loại ' . $request->ten_truyen . ' thành công!'
        ]);
    }
}
