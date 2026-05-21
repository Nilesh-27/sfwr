<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTwoFactor extends Model
{
    protected $table = 'user_2fa';

    protected $fillable = [
        'user_id_sfwr',
        'secret_base32_sfwr',
        'enabled_sfwr'
    ];

    /**
     * Relationship with User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id_sfwr', 'id_user_sfwr');
    }
}