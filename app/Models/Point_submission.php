<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Point_submission extends Model
{
    use HasFactory;

    protected $table = 'point_submission';
    protected $fillable = ['user_id', 'pillar_id', 'flow_name', 'flow_submitted', 'final_point', 'month'];
}
