<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title', 'content', 'seen_at',
    ];

    protected function casts(): array
    {
        return [
            'seen_at' => 'timestamp',
        ];
    }

    public function scopeSeen($query)
    {
        return $query->whereNotNull('seen_at');
    }
}
