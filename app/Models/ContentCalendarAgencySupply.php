<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentCalendarAgencySupply extends Model
{
    protected $table = 'b0655_supply';

    protected $fillable = ['item_name', 'sku_code', 'preferred', 'contract_until', 'warehouse_name', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
