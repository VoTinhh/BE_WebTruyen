<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ChuongSeeding extends Seeder
{

    public function run(): void
    {
        // Xóa dữ liệu cũ
        DB::table('chuongs')->delete();
        DB::table('chuongs')->truncate();
        // Lấy tất cả các truyện từ bảng truyens
        $truyens = DB::table('truyens')->get();

        $chuongs = [];

        // Mỗi truyện tạo 5 chương
        foreach ($truyens as $truyen) {
            for ($i = 1; $i <= 5; $i++) {
                $tenChuong = 'Chương ' . $i;
                $chuongs[] = [
                    'id_truyen' => $truyen->id,
                    'ten_chuong' => $tenChuong,
                    'slug_chuong' => Str::slug($tenChuong, '-') . '-' . $truyen->slug_truyen,
                    'tinh_trang' => 1,
                ];
            }
        }

        // Chèn dữ liệu chuongs vào bảng
        DB::table('chuongs')->insert($chuongs);
    }

}
