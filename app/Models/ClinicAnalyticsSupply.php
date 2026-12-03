<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicAnalyticsSupply extends Model
{
    protected $table = 'b0298_supply';

    protected $fillable = ['sku_code', 'last_cost', 'lead_days', 'contact_name', 'contract_until', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
