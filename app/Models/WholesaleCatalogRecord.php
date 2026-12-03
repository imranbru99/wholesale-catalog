<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleCatalogRecord extends Model
{
    protected $table = 'b0830_record';

    protected $fillable = ['order_no', 'account_name', 'location_name', 'handler_name', 'tax_amount', 'sequence_no'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
