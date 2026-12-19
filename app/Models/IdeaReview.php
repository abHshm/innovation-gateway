<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdeaReview extends Model
{
    protected $fillable = ['idea_id', 'reviewer_id', 'decision', 'score', 'comment'];

    public function idea() { return $this->belongsTo(Idea::class); }

    public function reviewer() { return $this->belongsTo(User::class, 'reviewer_id'); }
}
