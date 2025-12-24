<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Google_review_access_token extends Model
{
   use HasFactory;
   protected $table = 'google_review_access_token';
   protected $fillable = ['user_id', 'code','refresh_token'];
}
?>