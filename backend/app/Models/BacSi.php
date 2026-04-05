<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BacSi extends Model
{
    use HasFactory;

    protected $table = 'bacsi';
    protected $primaryKey = 'MaBacSi';
    public $timestamps = false;

    protected $fillable = [
        'MaUser',
        'HoTen',
        'SoDienThoai',
        'MaChuyenKhoa',
        'TrangThai',
        'anh_dai_dien',
        'gioithieu_banthan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'MaUser', 'MaUser');
    }

    public function chuyenkhoa()
    {
        return $this->belongsTo(ChuyenKhoa::class, 'MaChuyenKhoa', 'MaChuyenKhoa');
    }
}
