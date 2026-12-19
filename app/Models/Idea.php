<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Idea extends Model
{
    public const STATUSES = ['submitted', 'under_review', 'needs_revision', 'approved', 'rejected'];

    protected $fillable = ['user_id', 'category_id', 'title', 'summary', 'description', 'benefits', 'status'];

    public function user() { return $this->belongsTo(User::class); }

    public function category() { return $this->belongsTo(Category::class); }

    public function reviews() { return $this->hasMany(IdeaReview::class)->latest(); }

    public function project() { return $this->hasOne(Project::class); }

    public function isEditable(): bool
    {
        return in_array($this->status, ['submitted', 'needs_revision']);
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'approved' => 'success',
            'rejected' => 'danger',
            'needs_revision' => 'warning',
            'under_review' => 'info',
            default => 'secondary',
        };
    }
}
