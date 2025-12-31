<?php

use App\Http\Controllers\ChiTietChuongController;
use App\Http\Controllers\ChuongController;
use App\Http\Controllers\KhachHangController;
use App\Http\Controllers\KhachHangCreateController;
use App\Http\Controllers\NhanVienController;
use App\Http\Controllers\TheLoaiController;
use App\Http\Controllers\TheLoaiCreateController;
use App\Http\Controllers\TruyenController;
use App\Http\Controllers\TruyenCreateController;
use App\Http\Requests\TruyenCreateRequest;
use App\Models\ChiTietChuong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/admin/the-loai/create',[TheLoaiController::class,'store']);
Route::post('/admin/the-loai/delete',[TheLoaiController::class,'destroy']);
Route::post('/admin/the-loai/update',[TheLoaiController::class,'update']);
Route::get('/admin/the-loai/data',[TheLoaiController::class,'getdata']);
Route::post('/admin/the-loai/change-status', [TheLoaiController::class, 'changeStatus']);


Route::post('/admin/truyen/create',[TruyenController::class,'store']);
Route::post('/admin/truyen/delete',[TruyenController::class,'destroy']);
Route::post('/admin/truyen/update',[TruyenController::class,'update']);
Route::get('/admin/truyen/data',[TruyenController::class,'getdata']);
Route::post('/admin/truyen/change-status', [TruyenController::class, 'changeStatus']);

Route::post('/admin/dang-nhap',[NhanVienController::class,'login']);
Route::get('/admin/check-login',[NhanVienController::class,'checkLogin']);

Route::post('/khach-hang/dang-ky',[KhachHangController::class,'store']);
Route::post('/khach-hang/dang-nhap',[KhachHangController::class,'login']);
Route::get('/khach-hang/check-login',[KhachHangController::class,'checkLogin']);
Route::get('/admin/khach-hang/data',[KhachHangController::class,'getdata']);
Route::post('/admin/khach-hang/delete',[KhachHangController::class,'destroy']);
Route::post('/admin/khach-hang/update',[KhachHangController::class,'update']);
Route::post('/admin/khach-hang/change-status', [KhachHangController::class, 'changeStatus']);
Route::post('/admin/khach-hang/change-status-kich-hoat', [KhachHangController::class, 'changeStatusKichHoat']);

Route::post('/admin/chuong/create',[ChuongController::class,'store']);
Route::get('/admin/chuong/data',[ChuongController::class,'getdata']);
Route::post('/admin/chuong/delete',[ChuongController::class,'destroy']);
Route::post('/admin/chuong/update',[ChuongController::class,'update']);
Route::post('/admin/chuong/change-status', [ChuongController::class, 'changeStatus']);

Route::post('/admin/nhan-vien/create',[NhanVienController::class,'store'])->middleware('nhanVienMiddle');
Route::get('/admin/nhan-vien/data',[NhanVienController::class,'getdata'])->middleware('nhanVienMiddle');
Route::post('/admin/nhan-vien/delete',[NhanVienController::class,'destroy'])->middleware('nhanVienMiddle');
Route::post('/admin/nhan-vien/update',[NhanVienController::class,'update'])->middleware('nhanVienMiddle');
Route::post('/admin/nhan-vien/change-status', [NhanVienController::class, 'changeStatus'])->middleware('nhanVienMiddle');

Route::post('/admin/chuong/them-anh-chuong',[ChiTietChuongController::class,'store'])->middleware('khachHangMiddle');
Route::post('/admin/chuong/data-anh',[ChiTietChuongController::class,'getdata'])->middleware('khachHangMiddle');

Route::get('/truyen/data-open',[TruyenController::class,'getDataOpen']);
Route::post('/chuong/data-open',[ChuongController::class,'getDataOpen']);
Route::post('/chuong/data-anh-open',[ChuongController::class,'getDataOpenAnh']);
