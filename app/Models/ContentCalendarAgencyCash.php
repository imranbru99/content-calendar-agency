<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentCalendarAgencyCash extends Model
{
    protected $table = 'b0655_cash';

    protected $fillable = ['payer_name', 'issued_on', 'net_amount', 'chase_on', 'currency_code', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
