<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Routine extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'category_id',
        'subject_id',
        // 'teacher_id',
        'start_time',
        'end_time',
        'day',
        'shift',
    ];

    public function category(){
        return $this->belongsTo(Category::class,'category_id');
    }

    public function subject(){
        return $this->belongsTo(Subject::class,'subject_id');
    }

}
