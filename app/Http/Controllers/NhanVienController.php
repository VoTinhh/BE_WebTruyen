<?php

namespace App\Http\Controllers;

use App\Http\Requests\NhanVienCreateRquest;
use App\Http\Requests\NhanVienDeleteRquest;
use App\Http\Requests\NhanVienUpdateRquest;
use App\Models\NhanVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NhanVienController extends Controller
{

    public function store(NhanVienCreateRquest $request)
    {
        NhanVien::create([
                'email'     =>$request->email,
                'password'  =>$request->password,
                'ho_va_ten' =>$request->ho_va_ten,
                'is_block' =>$request->is_block,
        ]);
        return response()->json([
            'status'    => 1,
            'message'   => 'Đã tạo tài khoản nhân viên ' . $request->email . ' thành công!'
        ]);
    }
    public function getdata()
    {
        $data = NhanVien::get();
        return response()->json([
            'data'  =>$data
        ]);
    }
    public function destroy(NhanVienDeleteRquest $request)
    {
        NhanVien::where('id', $request->id)->delete();
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã xóa nhân viên ' . $request->ho_va_ten . ' thành công!'
        ]);
    }
    public function update(NhanVienUpdateRquest $request)
    {
        NhanVien::where('id',$request->id)->update([
                'email'     =>$request->email,
                'password'  =>$request->password,
                'ho_va_ten' =>$request->ho_va_ten,
                'is_block' =>$request->is_block,
        ]);
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã cập nhật nhân viên ' . $request->ho_va_ten . ' thành công!'
        ]);
    }
    public function changeStatus(Request $request)
    {
        $Nhan_vien = NhanVien::where('id', $request->id)->first();
        if($Nhan_vien->is_block == 1)
        {
            $Nhan_vien->is_block=0;
            $Nhan_vien->save();
        } else {
            $Nhan_vien->is_block=1;
            $Nhan_vien->save();
        }
        return response()->json([
            'status'    =>1,
            'message'   =>'Đã đổi trạng thái nhân viên ' . $request->ho_va_ten . ' thành công!'
        ]);
    }

    public function login(Request $request)
    {
        $user = NhanVien::where('email', $request->email)
                         ->where('password', $request->password)
                         ->first();

        if ($user) {
            return response()->json([
                'status'    => 1,
                'message'   => 'Đăng nhập thành công',
                'token'     => $user->createToken('key_admin')->plainTextToken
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
        if($user && $user instanceof \App\Models\NhanVien){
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
