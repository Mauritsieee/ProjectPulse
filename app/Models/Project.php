<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = ['owner_id', 'name', 'description', 'is_archived', 'icon', 'color_scheme'];

    protected $casts = [
        'is_archived' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(ProjectMember::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function memberUsers()
    {
        return $this->belongsToMany(User::class, 'project_members');
    }

    public function allUsers()
    {
        return User::where('id', $this->owner_id)
            ->orWhereIn('id', $this->members()->pluck('user_id'));
    }

    public static function getIconOptions()
    {
        return [
            '🎨' => 'Art',
            '📱' => 'Mobile',
            '🚀' => 'Rocket',
            '💼' => 'Briefcase',
            '📊' => 'Chart',
            '💻' => 'Laptop',
            '👥' => 'People',
            '🔧' => 'Tools',
            '🗄️' => 'Database',
            '🔐' => 'Security',
            '🌐' => 'Server',
            '🧠' => 'AI',
            '📡' => 'Cloud',
            '⚙️' => 'Processor',
            '🔌' => 'Integration',
            '📲' => 'IoT',
        ];
    }

    public static function getColorSchemes()
    {
        return [
            'cyan' => [
                'name' => 'Cyan',
                'bg' => 'from-cyan-500/20 to-cyan-400/10',
                'border' => 'border-cyan-500/30',
                'accent' => 'text-cyan-400',
            ],
            'neon-purple' => [
                'name' => 'Neon Purple',
                'bg' => 'from-purple-500/20 to-purple-400/10',
                'border' => 'border-purple-500/30',
                'accent' => 'text-purple-400',
            ],
            'golden-yellow' => [
                'name' => 'Golden Yellow',
                'bg' => 'from-amber-500/20 to-amber-400/10',
                'border' => 'border-amber-500/30',
                'accent' => 'text-amber-400',
            ],
            'coral-red' => [
                'name' => 'Coral Red',
                'bg' => 'from-red-500/20 to-red-400/10',
                'border' => 'border-red-500/30',
                'accent' => 'text-red-400',
            ],
            'lime-green' => [
                'name' => 'Lime Green',
                'bg' => 'from-lime-500/20 to-lime-400/10',
                'border' => 'border-lime-500/30',
                'accent' => 'text-lime-400',
            ],
            'sky-blue' => [
                'name' => 'Sky Blue',
                'bg' => 'from-blue-500/20 to-blue-400/10',
                'border' => 'border-blue-500/30',
                'accent' => 'text-blue-400',
            ],
            'bright-orange' => [
                'name' => 'Bright Orange',
                'bg' => 'from-orange-500/20 to-orange-400/10',
                'border' => 'border-orange-500/30',
                'accent' => 'text-orange-400',
            ],
            'hot-pink' => [
                'name' => 'Hot Pink',
                'bg' => 'from-pink-500/20 to-pink-400/10',
                'border' => 'border-pink-500/30',
                'accent' => 'text-pink-400',
            ],
            'teal-bright' => [
                'name' => 'Teal Bright',
                'bg' => 'from-teal-500/20 to-teal-400/10',
                'border' => 'border-teal-500/30',
                'accent' => 'text-teal-400',
            ],
            'silver-gray' => [
                'name' => 'Silver Gray',
                'bg' => 'from-slate-300/20 to-slate-200/10',
                'border' => 'border-slate-300/30',
                'accent' => 'text-slate-300',
            ],
        ];
    }

    public function getColorConfig()
    {
        $schemes = self::getColorSchemes();
        return $schemes[$this->color_scheme] ?? $schemes['cyan'];
    }
}

