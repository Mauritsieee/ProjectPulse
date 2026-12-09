<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = [
        'project_id', 'assigned_to', 'title', 'description',
        'status', 'priority', 'due_date', 'estimated_minutes', 'position'
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function getFormattedEstimate()
    {
        if (!$this->estimated_minutes) {
            return null;
        }

        $hours = intdiv($this->estimated_minutes, 60);
        $minutes = $this->estimated_minutes % 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours}h {$minutes}m";
        } elseif ($hours > 0) {
            return "{$hours}h";
        } else {
            return "{$minutes}min";
        }
    }

    public static function statuses()
    {
        return ['Backlog', 'To Do', 'In Progress', 'On Hold', 'Done', 'Cancelled'];
    }

    public static function openStatuses()
    {
        return ['Backlog', 'To Do', 'In Progress', 'On Hold'];
    }

    public static function closedStatuses()
    {
        return ['Done', 'Cancelled'];
    }
}
