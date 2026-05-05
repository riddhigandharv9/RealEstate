<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bio',
        'experience',
        'rating',
        'total_properties',
    ];

    protected $appends = ['name', 'email', 'avatar', 'role'];

    public function getNameAttribute() {
        return $this->user->name ?? 'Agent';
    }

    public function getEmailAttribute() {
        return $this->user->email ?? '';
    }

    public function getAvatarAttribute() {
        return $this->user->profile_image ?? '/website/images/default-avatar.png';
    }

    public function getRoleAttribute() {
        return $this->user->role ?? 'agent';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
