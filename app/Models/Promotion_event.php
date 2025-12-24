<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion_event extends Model
{
    use HasFactory;
	protected $table = 'promotion_events';

    protected $fillable = ['event_id','days','status'];


    public function author(){
        return $this->belongsTo(Event::class,'event_id');
    }
}
