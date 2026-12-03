<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicAnalyticsRecord extends Model
{
    protected $table = 'b0298_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'reference_code', 'quantity_count', 'handler_name'];

    protected $casts = ['fee_amount' => 'decimal:2'];
}
