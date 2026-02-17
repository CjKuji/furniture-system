<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FurnitureInquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'image_path',
        'furniture_type',
        'custom_type',
        'material',
        'width',
        'height',
        'depth',
        'color',
        'notes',
        'status'
    ];

    protected $casts = [
        'width' => 'integer',
        'height' => 'integer',
        'depth' => 'integer',
    ];

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper to get full image URL from Supabase
    public function getImageUrlAttribute()
    {
        // You'll implement this later with Supabase storage
        return $this->image_path;
    }

    // Helper to get furniture type (handles custom_type)
    public function getDisplayTypeAttribute()
    {
        if ($this->furniture_type === 'other' && $this->custom_type) {
            return $this->custom_type;
        }
        return ucfirst($this->furniture_type);
    }

    // Scopes for filtering
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}