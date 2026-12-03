<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonControlPanelCash extends Model
{
    protected $table = 'b0708_cash';

    protected $fillable = ['payer_name', 'net_amount', 'tax_amount', 'method_name', 'currency_code', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
