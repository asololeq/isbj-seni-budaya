<?php

namespace App\Models;

use App\Models\Concerns\HasContentMediaAndSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory, HasContentMediaAndSlug;

    protected $table = 'announcements';

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'content',
        'file_attachment',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
