<?php

namespace App\Models;

use App\Models\Concerns\HasContentMediaAndSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory, HasContentMediaAndSlug;

    protected $table = 'facilities';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'content',
        'image',
        'status',
    ];

    protected function slugSourceField(): string
    {
        return 'name';
    }
}
