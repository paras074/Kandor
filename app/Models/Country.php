<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User_wallet_history;
use App\Models\GoogleAccount;

class Country extends Model
{
   use HasFactory;
   protected $table = 'countries';
   protected $fillable = [ 'code','name','alpha_3'];
}


?>