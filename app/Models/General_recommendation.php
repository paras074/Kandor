<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class General_recommendation extends Model
{
    use HasFactory;

    protected $table = 'general_recommendation';
    protected $fillable = ['partner_id', 'service_product_key', 'health_pillar_id', 'question_result', 'level'];
}
