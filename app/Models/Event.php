<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    protected $fillable = ['event_name','event_des','event_category_id','event_banner','event_feature_img','event_location','event_start_date','event_end_date','event_start_time','event_end_time','user_id','event_start_date_time','event_end_date_time'];


    public function author(){
        return $this->belongsTo(User::class,'user_id');
    }
}
