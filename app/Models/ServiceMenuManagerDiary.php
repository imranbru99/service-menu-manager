<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceMenuManagerDiary extends Model
{
    protected $table = 'b0683_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'closed_flag', 'minutes_spent', 'next_step', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'happened_on' => 'date'];
}
