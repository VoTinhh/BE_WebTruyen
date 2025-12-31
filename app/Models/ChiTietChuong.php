<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChiTietChuong extends Model
{
   protected $table = 'chi_tiet_chuongs';
   protected $fillable = [
        'id_chuong',
        'link_hinh_anh',
        'thu_tu',
   ];

}
