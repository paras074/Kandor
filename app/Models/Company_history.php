<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company_history extends Model
{
   use HasFactory;
   protected $table = 'company_history';
   protected $fillable = [ 'user_id','company_id','credit_amt'];

   public function company()
   {
      return $this->belongsTo('App\Models\Ad_company', 'company_id'); 
   }

   public function user()
   {
      return $this->belongsTo('App\Models\User', 'user_id'); 
   }

  

}


?>