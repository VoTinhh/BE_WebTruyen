<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TheLoaiSeeding extends Seeder
{

    public function run(): void
    {
        DB::table('the_loais')->delete();
        DB::table('the_loais')->truncate();
        DB::table('the_loais')->insert([
            [
                'ten_the_loai' => 'Hành động',
                'slug_the_loai' => 'hanh-dong',
                'tinh_trang' => 1,
            ],
            [
                'ten_the_loai' => 'Phiêu lưu',
                'slug_the_loai' => 'phieu-luu',
                'tinh_trang' => 1,
            ],
            [
                'ten_the_loai' => 'Hài hước',
                'slug_the_loai' => 'hai-huoc',
                'tinh_trang' => 1,
            ],
            [
                'ten_the_loai' => 'Tình cảm',
                'slug_the_loai' => 'tinh-cam',
                'tinh_trang' => 1,
            ],
            [
                'ten_the_loai' => 'Kinh dị',
                'slug_the_loai' => 'kinh-di',
                'tinh_trang' => 1,
            ],
            [
                'ten_the_loai' => 'Trinh thám',
                'slug_the_loai' => 'trinh-tham',
                'tinh_trang' => 1,
            ],
            [
                'ten_the_loai' => 'Viễn tưởng',
                'slug_the_loai' => 'vien-tuong',
                'tinh_trang' => 1,
            ],
            [
                'ten_the_loai' => 'Thần thoại',
                'slug_the_loai' => 'than-thoai',
                'tinh_trang' => 1,
            ],
            [
                'ten_the_loai' => 'Lãng mạn',
                'slug_the_loai' => 'lang-man',
                'tinh_trang' => 1,
            ],
            [
                'ten_the_loai' => 'Siêu nhiên',
                'slug_the_loai' => 'sieu-nhien',
                'tinh_trang' => 1,
            ]
        ]);
    }
}
