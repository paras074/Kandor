<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User_wallet_history;
use App\Models\Calendar;

class GoogleAccount extends Model
{
   use HasFactory;
   protected $table = 'googleAccounts';

   protected $fillable = ['google_id', 'name', 'token'];
   protected $casts = ['token' => 'json'];

    public function user_wallet_history()
    {
        return $this->belongsTo(User_wallet_history::class);
    }

    public function calendars()
    {
        return $this->hasMany(Calendar::class);
    }
}


?>