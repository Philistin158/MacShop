<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
  protected $fillable = [
    'name',
    'email',
    'password',
    'role',    // Doit correspondre à votre migration
    'phone',   // Ajouté car présent dans votre migration
    'address', // Ajouté car présent dans votre migration
];

// Cette méthode centralise la logique pour éviter les erreurs RouteNotFound
public function dashboardRoute()
{
    return $this->role === 'admin' ? 'admin.dashboard' : 'client.dashboard';
}

public function isAdmin()
{
    return $this->role === 'admin';
}

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }



 


}
