<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chuong extends Model
{
    protected $table = 'chuongs';
    protected $fillable = [
        'id_truyen',
        'ten_chuong',
        'slug_chuong',
        'tinh_trang',
    ];
}
