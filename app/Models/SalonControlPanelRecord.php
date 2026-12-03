<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonControlPanelRecord extends Model
{
    protected $table = 'b0708_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'opened_on', 'condition_note', 'renewal_on'];

    protected $casts = ['retail_added' => 'boolean', 'opened_on' => 'date', 'renewal_on' => 'date'];
}
