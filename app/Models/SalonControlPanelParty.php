<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonControlPanelParty extends Model
{
    protected $table = 'b0708_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'channel_name', 'money_amount', 'sequence_no'];

    protected $casts = ['opened_on' => 'date', 'money_amount' => 'decimal:2'];
}
