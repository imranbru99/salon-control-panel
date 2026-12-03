<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonControlPanelSupply extends Model
{
    protected $table = 'b0708_supply';

    protected $fillable = ['item_name', 'last_cost', 'contract_until', 'warehouse_name', 'supply_note', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
