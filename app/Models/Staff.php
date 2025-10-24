<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;
    const EMPLOYEE_TYPE_PART_TIME = 0;
    const EMPLOYEE_TYPE_FULL_TIME = 1;

    const JOB_ROLE_ADMINISTRATOR = 1;
    const JOB_ROLE_TEACHER       = 2;
    const JOB_ROLE_ACCOUNTANT    = 3;
    const JOB_ROLE_LIBRARIAN     = 4;

    const IMG_URL = [
        1 => 'images/administrator.png',
        2 => 'images/teacher.png',
        3 => 'images/account.png',
        4 => 'images/librarian.png',
    ];

    protected $fillable = [
        'user_id',
        'full_name',
        'subject_id',
        'gender',
        'mobile_number',
        'temporary_address',
        'permanent_address',
        'employment_type',
        'job_role',
        'qualification',
        'joined_date',
        'salary',
        'years_of_experience',
        'dob',
    ];

    protected $casts = [
        'joined_date' => 'date',
    ];

    public static function getEmployeeTypes()
    {
        return [
            self::EMPLOYEE_TYPE_FULL_TIME => 'Full-Time',
            self::EMPLOYEE_TYPE_PART_TIME => 'Part-Time',
        ];
    }

    public static function getJobRoles()
    {
        return [
            self::JOB_ROLE_ADMINISTRATOR => 'Administrator',
            self::JOB_ROLE_TEACHER       => 'Teacher',
            self::JOB_ROLE_ACCOUNTANT    => 'Accountant',
            self::JOB_ROLE_LIBRARIAN     => 'Librarian',
        ];
    }

    public function getJobRoleNameAttribute()
    {
        return self::getJobRoles()[$this->job_role] ?? 'Unknown';
    }

    public function getEmployeeTypesNameAttribute()
    {
        return self::getEmployeeTypes()[$this->employment_type] ?? 'Unknown';
    }

    public function user() 
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
