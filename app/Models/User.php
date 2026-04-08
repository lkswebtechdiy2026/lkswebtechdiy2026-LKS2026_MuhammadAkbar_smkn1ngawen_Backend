<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles, HasUuids, HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password', 
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- Relationship ---
    public function business_verifications() {
        return $this->hasMany(business_verifications::class, 'user_id');
    }

    public function verified_verifications() {
        return $this->hasMany(business_verifications::class, 'verified_by');
    }
    
    public function application_logs() {
        return $this->hasMany(applications_logs::class, 'user_id');
    }

    public function IsAdmin() { 
        return strtolower($this->role) === 'admin'; 
    }

    public function IsApplicant() { 
        return strtolower($this->role) === 'applicant'; 
    }

    public function IsVerifier() { 
        return strtolower($this->role) === 'verifier'; 
    }

    public function IsAnalyst() { 
        return strtolower($this->role) === 'analyst'; 
    }

    public function IsManager() { 
        return strtolower($this->role) === 'manager'; 
    }
}
