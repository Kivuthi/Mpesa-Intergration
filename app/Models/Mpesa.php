<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mpesa extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'user_id',
        'MerchantRequestID',
        'CheckoutRequestID',
        'ResultCode',
        'ResultDesc',
        'receiptNumber',
        'status',
        'phone_number',
        'amount',
    ];
}
