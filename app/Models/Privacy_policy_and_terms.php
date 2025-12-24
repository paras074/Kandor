<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Privacy_policy_and_terms extends Model
{
    use HasFactory;
    protected $table = 'privacy_policy_and_terms';
    protected $fillable = ['type','content'];
}
