<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NhanVienSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('nhan_viens')->delete();
        DB::table('nhan_viens')->truncate();
        DB::table('nhan_viens')->insert([
            [
                'email' =>'quoclongdng@gmail.com',
                'password'=>'123456',
                'ho_va_ten'=>'Nguyễn Quốc Long',
            ],
            [
                'email' =>'quoclong@gmail.com',
                'password'=>'123456',
                'ho_va_ten'=>'Nguyễn Quốc Long',
            ]
        ]);
    }
}
