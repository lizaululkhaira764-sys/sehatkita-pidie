<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Education extends Model
{
    use HasFactory;

    protected $table = 'educations';

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'short_summary',
        'key_points',
        'image_path',
        'read_time',
        'views',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'key_points' => 'array',
            'read_time' => 'integer',
            'views' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
