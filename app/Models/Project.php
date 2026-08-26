<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $table = 'projects';

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'status',
        'priority',
        'started_at',
        'completed_at',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-generate slug when creating
        static::creating(function ($project) {
            if (empty($project->slug)) {
                $project->slug = static::generateUniqueSlug($project->name, $project->user_id);
            }
            
            // Set started_at if status is active and not set
            if ($project->status === 'active' && !$project->started_at) {
                $project->started_at = now();
            }
        });

        // Update slug when name changes
        static::updating(function ($project) {
            if ($project->isDirty('name') && empty($project->slug)) {
                $project->slug = static::generateUniqueSlug($project->name, $project->user_id, $project->id);
            }

            // Set completed_at when status changes to completed
            if ($project->isDirty('status') && $project->status === 'completed' && !$project->completed_at) {
                $project->completed_at = now();
            }

            // Clear completed_at if status changes from completed
            if ($project->isDirty('status') && $project->getOriginal('status') === 'completed' && $project->status !== 'completed') {
                $project->completed_at = null;
            }
        });

        // After creating, make sure slug exists
        static::created(function ($project) {
            if (empty($project->slug)) {
                $project->slug = static::generateUniqueSlug($project->name, $project->user_id, $project->id);
                $project->saveQuietly(); // Save without triggering events again
            }
        });
    }

    /**
     * Generate unique slug
     */
    protected static function generateUniqueSlug($name, $userId, $ignoreId = null)
    {
        $slug = Str::slug($name);
        
        // If slug is empty, use random string
        if (empty($slug)) {
            $slug = 'project-' . Str::random(8);
        }
        
        $originalSlug = $slug;
        $count = 1;

        while (static::where('user_id', $userId)
            ->where('slug', $slug)
            ->when($ignoreId, function ($query) use ($ignoreId) {
                return $query->where('id', '!=', $ignoreId);
            })
            ->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    /**
     * Get the user that owns the project
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get only active projects
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to get only paused projects
     */
    public function scopePaused($query)
    {
        return $query->where('status', 'paused');
    }

    /**
     * Scope to get only completed projects
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope to get only archived projects
     */
    public function scopeArchived($query)
    {
        return $query->where('status', 'archived');
    }

    /**
     * Scope by priority
     */
    public function scopePriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * Scope for urgent projects
     */
    public function scopeUrgent($query)
    {
        return $query->where('priority', 'urgent');
    }

    /**
     * Search projects by name or description
     */
    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'LIKE', "%{$term}%")
              ->orWhere('description', 'LIKE', "%{$term}%");
        });
    }

    /**
     * Get formatted created date
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('M d, Y');
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'active' => 'badge-success',
            'paused' => 'badge-warning',
            'completed' => 'badge-info',
            'archived' => 'badge-ghost'
        ];

        return $badges[$this->status] ?? 'badge-ghost';
    }

    /**
     * Get priority badge color
     */
    public function getPriorityBadgeAttribute()
    {
        $badges = [
            'low' => 'badge-ghost',
            'medium' => 'badge-info',
            'high' => 'badge-warning',
            'urgent' => 'badge-error'
        ];

        return $badges[$this->priority] ?? 'badge-ghost';
    }

    /**
     * Get project duration in days
     */
    public function getDurationAttribute()
    {
        if (!$this->started_at) {
            return null;
        }

        $endDate = $this->completed_at ?? now();
        return $this->started_at->diffInDays($endDate);
    }

    /**
     * Check if project is overdue (more than 30 days without completion)
     */
    public function getIsOverdueAttribute()
    {
        if ($this->status === 'completed' || !$this->started_at) {
            return false;
        }

        return $this->started_at->diffInDays(now()) > 30;
    }
}