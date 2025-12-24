<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Default_recommendation extends Model
{
    use HasFactory;

    protected $table = 'default_recommendation';
    protected $fillable = ['partner_id', 'service_product_key', 'wellbeing_point'];
}
