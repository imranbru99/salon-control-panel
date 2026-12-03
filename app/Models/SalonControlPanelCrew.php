<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonControlPanelCrew extends Model
{
    protected $table = 'b0708_crew';

    protected $fillable = ['role_title', 'phone_no', 'hours_week', 'review_on', 'crew_note', 'emergency_name'];

    protected $casts = ['review_on' => 'date'];
}
