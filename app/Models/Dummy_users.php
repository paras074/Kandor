<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dummy_users extends Model
{
   use HasFactory;
   protected $table = 'dummy_users';
   protected $fillable = ['firstname', 'lastname', 'email', 'business_phone_number', 'business_name', 'business_category', 'password', 'postcode', 'business_address', 'business_address2', 'city', 'country', 'website', 'instagram', 'business_service'];
}

?>