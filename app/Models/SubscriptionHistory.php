<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionHistory extends Model
{
    protected $table = 'subscription_history';
    public $timestamps = false;

    protected $fillable = [
        'subscription_id',
        'action',
        'old_status',
        'new_status',
        'notes'
    ];

    public function subscription() {
        return $this->belongsTo(UserSubscription::class, 'subscription_id');
    }
}
