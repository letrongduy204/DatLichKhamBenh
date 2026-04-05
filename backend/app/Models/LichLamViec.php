<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LichLamViec extends Model
{
    use HasFactory;

    protected $table = 'lichlamviec';
    protected $primaryKey = 'MaLich';
    public $timestamps = false; // No created_at, updated_at

    protected $fillable = [
        'MaBacSi',
        'NgayLamViec',
        'CaLamViec',
        'SoLuongToiDa',
        'SoLuongDaDat'
    ];

    public function bacsi()
    {
        return $this->belongsTo(BacSi::class, 'MaBacSi', 'MaBacSi');
    }
}
