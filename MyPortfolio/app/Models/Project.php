<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'github_url',
        'project_url',
        'technologies',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'technologies' => 'array',
        'is_featured' => 'boolean',
    ];

    /**
     * Get the gallery images for this project.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order');
    }

    /**
     * Scope to order projects by sort_order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }

    /**
     * Scope for featured projects.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Get technologies as an array (handles both JSON array and comma-separated string).
     */
    public function getTechnologiesArrayAttribute()
    {
        if (is_array($this->technologies)) {
            return $this->technologies;
        }
        
        if (is_string($this->technologies) && !empty($this->technologies)) {
            // Try to decode as JSON first
            $decoded = json_decode($this->technologies, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
            // If not JSON, treat as comma-separated string
            return array_map('trim', explode(',', $this->technologies));
        }
        
        return [];
    }
}
