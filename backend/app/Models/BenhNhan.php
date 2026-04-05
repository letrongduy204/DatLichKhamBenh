<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BenhNhan extends Model
{
    use HasFactory;

    protected $table = 'benhnhan';
    protected $primaryKey = 'MaBenhNhan';
    public $timestamps = false;

    protected $fillable = [
        'MaUser',
        'HoTen',
        'NgaySinh',
        'GioiTinh',
        'SoDienThoai',
        'DiaChi',
        'NhomMau',
        'DiUng'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'MaUser', 'MaUser');
    }
}
