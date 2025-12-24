<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User_wallet_history;
use App\Models\Calendar;

class Google_credentials extends Model
{
   use HasFactory;
   protected $table = 'google_credentials';

   protected $fillable = ['client_id', 'client_secret'];
   
}


?>