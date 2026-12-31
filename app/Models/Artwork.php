<?php

namespace App\Models;

use App\Models\Concerns\HasContentMediaAndSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artwork extends Model
{
    use HasFactory, HasContentMediaAndSlug;

    protected $table = 'artworks';

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'artist_name',
        'category',
        'medium',
        'year',
        'description',
        'image',
        'is_featured',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'year' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
