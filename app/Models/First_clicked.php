<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class First_clicked extends Model
{
    use HasFactory;

    protected $table = 'first_clicked';
    protected $fillable = ['user_id', 'click_type', 'current_month'];
}
