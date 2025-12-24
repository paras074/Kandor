<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questionnaire_submission extends Model
{
    use HasFactory;

    protected $table = 'questionnaire_submission';
    protected $fillable = ['user_id', 'pillar_id', 'questionnaire_data', 'interpretation_data', 'final_score', 'is_submitted', 'submission_date', 'month'];
}
