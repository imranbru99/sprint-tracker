<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sprint extends Model
{
    protected $table = 'sprints';

    protected $fillable = ['name', 'goal', 'start_on', 'end_on'];

    protected $casts = ['start_on' => 'date', 'end_on' => 'date'];
}
