<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $table = 'permissions';
    protected $fillable = [
        'name',
        'slug',
        'description',
        'category',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function roles() {
        return $this->belongsToMany(Role::class, 'role_permissions');
    }

    public function users() {
        return $this->belongsToMany(User::class, 'user_permissions')->withPivot('granted');
    }
}
