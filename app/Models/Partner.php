<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    public const TYPES = ['industry', 'government', 'academic', 'ngo'];

    protected $fillable = ['name', 'type', 'contact_email', 'website', 'description', 'status'];

    public function projects() { return $this->belongsToMany(Project::class)->withTimestamps(); }
}
