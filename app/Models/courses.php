<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Database\Factories\CoursesFactory;
class courses extends Model
{
    use HasFactory;
    protected $table = 'courses';
    protected $fillable = [
        'course_name',
        'course_link',
        'status',
        'description',
    ];
    protected static function newFactory()
    {
        return CoursesFactory::new();
    }

}
