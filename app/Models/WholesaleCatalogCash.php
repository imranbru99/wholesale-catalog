<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleCatalogCash extends Model
{
    protected $table = 'b0830_cash';

    protected $fillable = ['reference_code', 'money_note', 'due_on', 'net_amount', 'tax_amount', 'money_state'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
