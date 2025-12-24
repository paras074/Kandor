<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model{

    use HasFactory;
    protected $table = 'chat';
    protected $fillable = ['advocate_id', 'user_id', 'message_for', 'message', 'is_read'];
    
}

?>