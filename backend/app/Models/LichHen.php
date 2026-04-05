<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LichHen extends Model
{
    use HasFactory;

    protected $table = 'lichhen';
    protected $primaryKey = 'MaLichHen';
    public $timestamps = false; // No updated_at, manually manage Created_at

    protected $fillable = [
        'MaBenhNhan',
        'MaBacSi',
        'NgayHen',
        'TrangThai',
        'GhiChuBenhNhan',
        'LyDoKham',
        'KieuLich',
        'ThoiGianDen',
        'ThoiGianBatDauKham',
        'ThoiGianKetThuc',
        'Created_at',
        'MaTimeSlot'
    ];

    public function bacsi()
    {
        return $this->belongsTo(BacSi::class, 'MaBacSi', 'MaBacSi');
    }

    public function benhnhan()
    {
        return $this->belongsTo(BenhNhan::class, 'MaBenhNhan', 'MaBenhNhan');
    }

    public function timeslot()
    {
        return $this->belongsTo(TimeSlot::class, 'MaTimeSlot', 'MaTimeSlot');
    }

    public function ketquakham()
    {
        return $this->hasOne(KetQuaKham::class, 'MaLichHen', 'MaLichHen');
    }
}
