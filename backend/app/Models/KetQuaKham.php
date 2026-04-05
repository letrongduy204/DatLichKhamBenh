<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KetQuaKham extends Model
{
    use HasFactory;

    protected $table = 'ketquakham';
    protected $primaryKey = 'MaKetQua';
    public $timestamps = false;

    protected $fillable = [
        'MaLichHen',
        'TrieuChung',
        'ChuanDoan',
        'ChuanDoanICD',
        'LoiKhuyen',
        'DonThuoc',
        'DonThuocChiTiet',
        'NgayTaiKham',
        'CanNang',
        'ChieuCao',
        'HuyetAp',
        'NhietDo',
        'Mach',
        'SpO2',
        'NhipTho',
        'DaKy',
        'ThoiGianKy'
    ];

    protected $casts = [
        'DonThuocChiTiet' => 'array',
        'DaKy' => 'boolean',
        'ThoiGianKy' => 'datetime'
    ];

    public function lichhen()
    {
        return $this->belongsTo(LichHen::class, 'MaLichHen', 'MaLichHen');
    }
}
