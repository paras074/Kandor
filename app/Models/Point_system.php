<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Point_system extends Model
{
    use HasFactory;

    protected $table = 'point_system';
    protected $fillable = ['pillar_id', 'point', 'point_for', 'max_point', 'max_action', 'note'];
}
