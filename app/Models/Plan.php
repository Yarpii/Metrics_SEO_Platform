<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $table = 'plans';
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price_monthly',
        'price_yearly',
        'setup_fee',
        'currency',
        'billing_cycle',
        'features_json',
        'limits_json',
        'is_active',
        'is_featured',
        'display_order',
    ];

    protected $casts = [
        'price_monthly' => 'float',
        'price_yearly' => 'float',
        'setup_fee' => 'float',
        'features_json' => 'array',
        'limits_json' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function subscriptions() {
        return $this->hasMany(UserSubscription::class);
    }
}
