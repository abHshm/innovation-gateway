<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    public const STAGES = ['incubating', 'prototype', 'pilot', 'launched', 'completed'];

    protected $fillable = ['idea_id', 'owner_id', 'title', 'description', 'stage', 'start_date'];

    protected $casts = ['start_date' => 'date'];

    public function idea() { return $this->belongsTo(Idea::class); }

    public function owner() { return $this->belongsTo(User::class, 'owner_id'); }

    public function updates() { return $this->hasMany(ProjectUpdate::class)->latest(); }

    public function partners() { return $this->belongsToMany(Partner::class)->withTimestamps(); }

    public function stageIndex(): int
    {
        return array_search($this->stage, self::STAGES, true) ?: 0;
    }
}
