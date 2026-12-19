<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLES = ['admin', 'reviewer', 'innovator'];

    protected $fillable = ['name', 'email', 'password', 'role', 'phone'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }

    public function isStaff(): bool { return in_array($this->role, ['admin', 'reviewer']); }

    public function ideas() { return $this->hasMany(Idea::class); }

    public function projects() { return $this->hasMany(Project::class, 'owner_id'); }

    public function events() { return $this->belongsToMany(Event::class, 'event_registrations')->withTimestamps(); }
}
