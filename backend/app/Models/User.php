<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'MaUser';
    public $timestamps = false; // We use Created_at manually or handle it

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'Email',
        'MatKhau',
        'Role',
        // Legacy fields (from existing DB)
        'TrangThaiEmail',
        'MaXacThucEmail',
        'ThoiGianHetHanMaXacThuc',
        'ResetToken',
        'ResetTokenExpire',
        'TrangThaiToken',
        'Created_at',
        // New auth fields
        'verification_token',
        'email_verified_at',
        'reset_token',
        'reset_token_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'MatKhau',
        'ResetToken',
        'MaXacThucEmail',
        'reset_token',
        'verification_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'Created_at' => 'datetime',
            'ThoiGianHetHanMaXacThuc' => 'datetime',
            'ResetTokenExpire' => 'datetime',
            'email_verified_at' => 'datetime',
            'reset_token_expires_at' => 'datetime',
        ];
    }

    // Override the password field name for authentication
    public function getAuthPassword()
    {
        return $this->MatKhau;
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [
            'role' => $this->Role
        ];
    }

    // Relationships
    public function admin()
    {
        return $this->hasOne(Admin::class, 'MaUser', 'MaUser');
    }

    public function bacsi()
    {
        return $this->hasOne(BacSi::class, 'MaUser', 'MaUser');
    }

    public function benhnhan()
    {
        return $this->hasOne(BenhNhan::class, 'MaUser', 'MaUser');
    }
}
