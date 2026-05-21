<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'Users_sfwr';
    protected $primaryKey = 'id_user_sfwr';
    public $timestamps = false;

    protected $fillable = [
        'username_sfwr',
        'email_sfwr',
        'password_sfwr',
    ];

    protected $hidden = [
        'password_sfwr',
    ];

    public function getAuthIdentifierName(): string
    {
        return 'id_user_sfwr';
    }

    public function getAuthIdentifier()
    {
        return $this->{$this->getAuthIdentifierName()};
    }

    // Returns the actual hashed password VALUE from your custom column
    public function getAuthPassword(): string
    {
        return $this->password_sfwr;
    }

    /**
     * Relationship with UserTwoFactor
     */
    public function twoFactor()
    {
        return $this->hasOne(UserTwoFactor::class, 'user_id_sfwr', 'id_user_sfwr');
    }

    /**
     * Check if 2FA is enabled
     */
    public function isTwoFactorEnabled(): bool
    {
        return $this->twoFactor && $this->twoFactor->enabled_sfwr;
    }
}