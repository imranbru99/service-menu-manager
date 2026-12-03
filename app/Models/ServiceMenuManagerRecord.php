<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceMenuManagerRecord extends Model
{
    protected $table = 'b0683_record';

    protected $fillable = ['dish_name', 'course_name', 'allergen_note', 'recipe_note', 'window_start', 'external_ref'];

    protected $casts = ['window_start' => 'datetime'];
}
