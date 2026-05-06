<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentDonation extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'amount', 'payment_method', 'transaction_id', 'status'];
}
