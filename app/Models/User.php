<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * is_admin намеренно не входит в $fillable:
     * стать администратором через форму нельзя, только через tinker.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    /**
     * В адресах вида /users/{user} подставляется username, а не id.
     */
    public function getRouteKeyName(): string
    {
        return 'username';
    }

    /**
     * Гроссмейстеры, которых добавил пользователь.
     */
    public function grandmasters(): HasMany
    {
        return $this->hasMany(Grandmaster::class);
    }
}
