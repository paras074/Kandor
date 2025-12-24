<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Query_submit extends Model
{
    use HasFactory;
    protected $table = 'query_submit';
     protected $fillable = ['type','name','email','phone','plan','country','state','city','created_at'];


 
}
