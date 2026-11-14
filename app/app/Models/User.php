<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = ['name', 'phone', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, [UserRole::ADMIN, UserRole::SUPER_ADMIN], true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SUPER_ADMIN;
    }

    public function isLawyer(): bool
    {
        return $this->role === UserRole::LAWYER;
    }

    public function scopeAdmins($query)
    {
        return $query->whereIn('role', [UserRole::ADMIN,UserRole::SUPER_ADMIN]);
    }

    public function isUser(): bool
    {
        return $this->role === UserRole::USER;
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function writtenMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'writer_id');
    }
}
