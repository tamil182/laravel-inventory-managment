<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Register extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email', 
        'password',
        'role',
        'phone',
        'company',
        'address'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relationship with orders
    public function orders()
    {
        return $this->hasMany(Order::class, 'register_id');
    }
    public function register()
{
    return $this->belongsTo(Register::class, 'registers_id');
    return $this->belongsTo(Register::class, 'email', 'email');
}

    // Relationship with audit logs
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'register_id');
    }
}