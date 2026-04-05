<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChuyenKhoa extends Model
{
    use HasFactory;

    protected $table = 'chuyenkhoa';
    protected $primaryKey = 'MaChuyenKhoa';
    public $timestamps = false;

    protected $fillable = [
        'TenChuyenKhoa',
        'MoTa'
    ];
}
