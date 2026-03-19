<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class sanpham extends Model
{
    use SoftDeletes;
    protected $table = 'sanpham'; 
    
    protected $fillable = [
        'TenSp',
        'Loai',
        'Gia',
        'Nhacungcap',
    ];
}