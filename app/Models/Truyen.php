<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Truyen extends Model
{
    protected $table = 'truyens';
    protected $fillable = [
            'id_the_loai',
            'ten_truyen',
            'slug_truyen',
            'hinh_anh',
            'tac_gia',
            'mo_ta',
            'nam_phat_hanh',
            'tinh_trang',
    ];
}
