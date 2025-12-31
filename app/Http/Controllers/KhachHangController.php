<?php

namespace App\Http\Controllers;

use App\Http\Requests\KhachHangCreateRequest;
use App\Http\Requests\KhachHangDeleteRequest;
use App\Http\Requests\KhachHangUpdateRequest;
use App\Models\KhachHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KhachHangController extends Controller
{
    public function store(KhachHangCreateRequest $request)
    {
        KhachHang::create([
            'email'         =>$request->email,
            'password'      =>$request->password,
            'ho_va_ten'     =>$request->ho_va_ten,
        ]);
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã đăng ký khách hàng ' . $request->ho_va_ten . ' thành công!'
        ]);
    }
    public function getdata(){
        $data = KhachHang::get();
        return response()->json([
            'data'  =>$data
        ]);
    }
    public function update(KhachHangUpdateRequest $request)
    {
        KhachHang::where('id', $request->id)->update([
            'ho_va_ten'     =>$request->ho_va_ten,
            'email'         =>$request->email,
        ]);
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã cập nhật khách hàng ' . $request->ho_va_ten . ' thành công!'
        ]);
    }
    public function destroy(KhachHangDeleteRequest $request)
    {
        KhachHang::where('id', $request->id)->delete();
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã xóa khách hàng ' . $request->ho_va_ten . ' thành công!'
        ]);
    }
    public function changeStatus(Request $request)
    {
        $khach_hang = KhachHang::where('id', $request->id)->first();
        if($khach_hang->is_block == 1)
        {
            $khach_hang->is_block=0;
            $khach_hang->save();
        } else {
            $khach_hang->is_block=1;
            $khach_hang->save();
        }
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã đổi trạng thái khách hàng ' . $request->ho_va_ten . ' thành công!'
        ]);
    }
    public function changeStatusKichHoat(Request $request)
    {
        $khach_hang = KhachHang::where('id', $request->id)->first();
        if($khach_hang->is_active == 1)
        {
            $khach_hang->is_active=0;
            $khach_hang->save();
        } else {
            $khach_hang->is_active=1;
            $khach_hang->save();
        }
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã đổi trạng thái khách hàng ' . $request->ho_va_ten . ' thành công!'
        ]);
    }
    public function login(Request $request)
    {
        $user = KhachHang::where('email', $request->email)
                         ->where('password', $request->password)
                         ->first();

        if ($user) {
            return response()->json([
                'status'    => 1,
                'message'   => 'Đăng nhập thành công',
                'token'     => $user->createToken('key_khach-hang')->plainTextToken
            ]);
        } else {
            return response()->json([
                'status'    => 0,
                'message'   => 'Tài khoản hoặc mật khẩu không đúng',
            ]);
        }
    }
    public function checkLogin(){
        $user = Auth::guard('sanctum')->user();
        if($user && $user instanceof \App\Models\KhachHang){
            return response()->json([
                'status' => 1,
                'name'  =>  $user->ho_va_ten,
                'email'  =>  $user->email,
            ]);
        } else {
            return response()->json([
                'status' => 0,
            ]);
        }
    }
}
