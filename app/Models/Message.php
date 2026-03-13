<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'lead_id',
        'user_id', // Add this
        'direction',
        'message',
        'message_type',
        'media_url',
        'is_edited', // Add this
    ];

    protected $casts = [
        'is_edited' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['full_media_url', 'can_modify'];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFullMediaUrlAttribute()
    {
        if ($this->media_url) {
            if (filter_var($this->media_url, FILTER_VALIDATE_URL)) {
                return $this->media_url;
            }
            return asset('storage/' . $this->media_url);
        }
        return null;
    }

    public function getFileNameAttribute()
    {
        if ($this->media_url) {
            return basename($this->media_url);
        }
        return null;
    }

    // Check if current user can modify this message
    public function getCanModifyAttribute()
    {
        return $this->direction === 'outgoing' && $this->user_id === auth()->id();
    }
}