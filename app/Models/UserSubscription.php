<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSubscription extends Model
{
    protected $table = 'user_subscriptions';
    protected $fillable = [
        'user_id',
        'plan_id',
        'started_at',
        'expires_at',
        'cancelled_at',
        'status',
        'auto_renew',
        'payment_method',
        'payment_gateway',
        'gateway_subscription_id',
        'trial_ends_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'trial_ends_at' => 'datetime',
        'auto_renew' => 'boolean',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function plan() {
        return $this->belongsTo(Plan::class);
    }

    public function history() {
        return $this->hasMany(SubscriptionHistory::class, 'subscription_id');
    }
}
