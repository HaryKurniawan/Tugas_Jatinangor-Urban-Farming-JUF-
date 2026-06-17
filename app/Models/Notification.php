<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function scopeForUser($query, $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('user_id', $userId)
              ->orWhere('user_id', 'all');
        });
    }

    public function scopeForAdmin($query)
    {
        return $query->where('user_id', 'admin')
                    ->orWhere('user_id', 'all');
    }

    public function scopeForOwner($query)
    {
        return $query->where('user_id', 'owner')
                    ->orWhere('user_id', 'all');
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
}
