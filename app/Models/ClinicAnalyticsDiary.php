<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicAnalyticsDiary extends Model
{
    protected $table = 'b0298_diary';

    protected $fillable = ['location_name', 'entry_body', 'severity', 'witness_name', 'attachment_ref', 'happened_at'];

    protected $casts = ['happened_at' => 'datetime'];
}
