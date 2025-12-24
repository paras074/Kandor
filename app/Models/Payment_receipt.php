<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment_receipt extends Model
{
    use HasFactory;

    protected $table = 'payment_receipt';
    protected $fillable = ['user_id','partner_id','receipt_no','payment_date','partner_name','item_name','wallet_amount','card_amount','billing_address'];
}
