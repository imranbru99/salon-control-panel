<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonControlPanelDiary extends Model
{
    protected $table = 'b0708_diary';

    protected $fillable = ['attachment_ref', 'minutes_spent', 'diary_note', 'happened_on', 'follow_up_on', 'entry_body'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date'];
}
