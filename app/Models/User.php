<?php

namespace App\Models;

use App\Models\Document;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const  ADMIN  = 'admin';
    public const STUDENT = 'student';
    public const STAFF   = 'staff';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'password',
        'role',
        'is_email_verified',
        'email_verification_code',
        'profile_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_attempted_at' => 'datetime',
    ];

    public function student(){
        return $this->hasOne(Student::class);
    }
    public function document(){
        return $this->hasMany(Document::class,'user_id');
    }
    public function staff()
    {
        return $this->hasOne(Staff::class);

    }
}
