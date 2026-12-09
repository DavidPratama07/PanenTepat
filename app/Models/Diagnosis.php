<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Diagnosis extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vegetable_id',
        'disease_id',
        'detected_disease_name',
        'is_healthy',
        'confidence_score',
        'image_path',
        'image_data',
        'plant_block_name',
        'recovery_status',
        'ai_raw_recommendation',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_healthy' => 'boolean',
            'confidence_score' => 'decimal:2',
            'ai_raw_recommendation' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vegetable(): BelongsTo
    {
        return $this->belongsTo(Vegetable::class);
    }

    public function disease(): BelongsTo
    {
        return $this->belongsTo(Disease::class);
    }

    public function forumPosts(): HasMany
    {
        return $this->hasMany(ForumPost::class);
    }

    public function getImageUrlAttribute(): string
    {
        if (! empty($this->image_data)) {
            return route('diagnoses.image', $this);
        }

        return asset('storage/' . $this->image_path);
    }
}
