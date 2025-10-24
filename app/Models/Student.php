<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'fullName',
        'gender',
        'mobileNumber',
        'email',
        'temporaryAddress',
        'permanentAddress',
        'parentName',
        'parentMobileNumber',
        'faculty',
        'shift',
        'code',
        'grade',
        'user_id',
        'category_id',
        'batch'
    ];

    public function user() 
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function category(): BelongsTo 
    {
        return $this->belongsTo(Category::class);
    }
}
