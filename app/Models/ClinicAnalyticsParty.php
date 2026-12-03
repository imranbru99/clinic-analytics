<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicAnalyticsParty extends Model
{
    protected $table = 'b0298_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'balance_due', 'since_on', 'external_ref'];

    protected $casts = ['balance_due' => 'decimal:2', 'since_on' => 'date'];
}
