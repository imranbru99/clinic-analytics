<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicAnalyticsCash extends Model
{
    protected $table = 'b0298_cash';

    protected $fillable = ['reference_code', 'chase_on', 'issued_on', 'due_on', 'paid_amount', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'issued_on' => 'date', 'due_on' => 'date', 'paid_amount' => 'decimal:2'];
}
