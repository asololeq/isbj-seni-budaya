<?php

namespace App\Models;

use App\Models\Concerns\HasContentMediaAndSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exhibition extends Model
{
    use HasFactory, HasContentMediaAndSlug;

    protected $table = 'exhibitions';

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'location',
        'start_date',
        'end_date',
        'image',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTemporalStatusAttribute(): string
    {
        $today = now()->startOfDay();

        if ($this->start_date && $this->start_date->gt($today)) {
            return 'upcoming';
        }

        if ($this->end_date && $this->end_date->lt($today)) {
            return 'completed';
        }

        return 'ongoing';
    }

    public function getTemporalStatusLabelAttribute(): string
    {
        return match ($this->temporal_status) {
            'upcoming' => 'Mendatang',
            'completed' => 'Selesai',
            default => 'Berlangsung',
        };
    }
}
