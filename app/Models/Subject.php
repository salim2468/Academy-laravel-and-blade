<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function categories()
    {
        return $this->belongsToMany(Category::class,'category_subject','subject_id')->withPivot('class');
    }

    public function staff()
    {
        return $this->hasOne(Staff::class);
    }

}
