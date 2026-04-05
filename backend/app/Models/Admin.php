<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $table = 'admin';
    protected $primaryKey = 'MaAdmin';
    public $timestamps = false; // No created_at, updated_at

    protected $fillable = [
        'MaUser',
        'HoTen'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'MaUser', 'MaUser');
    }
}
