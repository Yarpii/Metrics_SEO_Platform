<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $table = 'user_profiles';
    protected $primaryKey = 'user_id';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'display_name',
        'avatar_url',
        'phone',
        'company',
        'website',
        'bio',
        'timezone',
        'language',
        'last_login_at',
        'last_login_ip',
    ];

    protected $casts = [
        'last_login_at' => 'datetime',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
