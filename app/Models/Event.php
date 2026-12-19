<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title_ar', 'title_en', 'description_ar', 'description_en', 'location', 'starts_at', 'capacity', 'created_by'];

    protected $casts = ['starts_at' => 'datetime'];

    public function getTitleAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->title_ar : ($this->title_en ?: $this->title_ar);
    }

    public function getDescriptionAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? $this->description_ar : ($this->description_en ?: $this->description_ar);
    }

    public function attendees() { return $this->belongsToMany(User::class, 'event_registrations')->withTimestamps(); }

    public function isFull(): bool
    {
        return $this->capacity && $this->attendees()->count() >= $this->capacity;
    }
}
