<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'sender_role',
        'recipient_role',
        'visible_to',
        'user_id',
        'seen'
    ];

    protected $casts = [
        'seen' => 'boolean'
    ];

    // Relationship with user if message is sent to specific user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope for unread messages
    public function scopeUnread($query)
    {
        return $query->where('seen', false);
    }

    // Scope for messages by recipient role
    public function scopeForRole($query, $role)
    {
        return $query->where('recipient_role', $role)
                    ->orWhere('visible_to', $role);
    }
}