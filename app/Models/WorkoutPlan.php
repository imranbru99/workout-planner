<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutPlan extends Model
{
    protected $table = 'workout_plans';

    protected $fillable = ['for_date', 'focus', 'moves', 'place'];

    protected $casts = ['for_date' => 'date'];
}
