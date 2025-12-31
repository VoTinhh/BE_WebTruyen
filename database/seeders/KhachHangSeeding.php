<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhachHangSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('khach_hangs')->delete();
        DB::table('khach_hangs')->truncate();
        DB::table('khach_hangs')->insert([
            [
                'email' =>'quoclongdng@gmail.com',
                'password'=>'123456',
                'ho_va_ten'=>'Nguyễn Quốc Long',
            ],
            [
                'email' =>'nguyenvanA@gmail.com',
                'password'=>'123456',
                'ho_va_ten'=>'Nguyễn Văn A',
            ],
            [
                'email' =>'nguyenvanB@gmail.com',
                'password'=>'123456',
                'ho_va_ten'=>'Nguyễn Văn B',
            ],
            [
                'email' =>'nguyenvanC@gmail.com',
                'password'=>'123456',
                'ho_va_ten'=>'Nguyễn Văn C',
            ],


        ]);
    }
}
