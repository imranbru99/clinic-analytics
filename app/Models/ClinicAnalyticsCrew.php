<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicAnalyticsCrew extends Model
{
    protected $table = 'b0298_crew';

    protected $fillable = ['station_name', 'skill_name', 'crew_note', 'emergency_name', 'shift_name', 'hourly_rate'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
