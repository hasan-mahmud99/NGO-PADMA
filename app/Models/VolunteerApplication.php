<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VolunteerApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'volunteer_id',
        'applicant_name',
        'phone',
        'address',
        'status',
    ];

    // Relationship with volunteer position
    public function volunteer()
    {
        return $this->belongsTo(Volunteer::class);
    }
}
