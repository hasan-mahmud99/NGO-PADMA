<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model
{
    use HasFactory;

    protected $fillable = [
        'position_name',
        'description',
        'status',
    ];

    // Relationship with applications
    public function applications()
    {
        return $this->hasMany(VolunteerApplication::class);
    }

    // Get pending applications count
    public function pendingApplicationsCount()
    {
        return $this->applications()->where('status', 'pending')->count();
    }
}
