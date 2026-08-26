<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'users';
    protected $fillable = [
        'email',
        'password_hash',
        'role_id',
        'status',
        'email_verified',
        'email_verified_at',
        'failed_login_attempts',
        'locked_until',
    ];

    protected $casts = [
        'email_verified' => 'boolean',
        'email_verified_at' => 'datetime',
        'locked_until' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /** 🔗 Relaties **/
    public function role() {
        return $this->belongsTo(\App\Models\Role::class, 'role_id');
    }

    public function profile() {
        return $this->hasOne(UserProfile::class);
    }

    public function subscriptions() {
        return $this->hasMany(UserSubscription::class);
    }

    public function permissions()
    {
        $relation = $this->belongsToMany(
            Permission::class,
            'user_permissions',
            'user_id',
            'permission_id'
        )->withPivot(['granted', 'created_at']);

        // Forceer timestamps uit — werkt in alle Eloquent versies
        $relation->timestamps = false;

        return $relation;
    }

    public function activity() {
        return $this->hasMany(ActivityLog::class);
    }
    public function allPermissions(): array
    {
        // 🧠 Caching per sessie om onnodige queries te vermijden
        if (isset($_SESSION['permissions_cache'][$this->id])) {
            return $_SESSION['permissions_cache'][$this->id];
        }

        // 🔹 Verzamel permissies van rol + user-specifieke permissies
        $rolePermissions = $this->role
            ? $this->role->permissions->pluck('slug')->toArray()
            : [];

        $userPermissions = $this->permissions
            ? $this->permissions->pluck('slug')->toArray()
            : [];

        // 🔁 Combineer & verwijder duplicaten
        $permissions = array_unique(array_merge($rolePermissions, $userPermissions));

        // 🗂️ Cache in sessie
        $_SESSION['permissions_cache'][$this->id] = $permissions;

        return $permissions;
    }
}
