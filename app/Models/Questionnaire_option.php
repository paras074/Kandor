<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questionnaire_option extends Model
{
    use HasFactory;

    protected $table = 'questionnaire_option';
    protected $fillable = ['question_id', 'type', 'option_name', 'interpretation_id'];
}
