<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceMenuManagerCrew extends Model
{
    protected $table = 'b0683_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'hired_on', 'skill_name', 'badge_code', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
