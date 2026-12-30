<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class StudyProgram extends Model
{
    use HasFactory;

    protected $table = 'study_programs';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'content',
        'image',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($studyProgram) {
            if (empty($studyProgram->slug)) {
                $studyProgram->slug = Str::slug($studyProgram->name);
            }
        });
    }
}
