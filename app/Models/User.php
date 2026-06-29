<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'username', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes,HasRoles;

    protected string $guard_name = 'api';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'deleted_at' => 'datetime',
        ];
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            'username' => $this->username,
            'role' => $this->getRoleNames()->first(),
        ];
    }

    /**
     * Site yang dikelola sebagai Super Site.
     */
    public function managedSites()
    {
        return $this->hasMany(Site::class, 'super_site_id');
    }

    /**
     * Site yang dikelola sebagai Manager Security.
     */
    public function securitySites()
    {
        return $this->hasMany(Site::class, 'manager_security_id');
    }

        // protected function role(): Attribute
        // {
        //     return Attribute::get(fn (): string => match ($this->username) {
        //         'superadmin' => 'superadmin',
        //         'superuser' => 'superuser',
        //         'client' => 'client',
        //         'petugas' => 'petugas',
        //         'managersecurity' => 'managersecurity',
        //         default => 'user',
        //     });
        // }
}
