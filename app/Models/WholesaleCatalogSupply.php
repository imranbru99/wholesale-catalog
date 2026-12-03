<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleCatalogSupply extends Model
{
    protected $table = 'b0830_supply';

    protected $fillable = ['warehouse_name', 'currency_code', 'pack_qty', 'last_cost', 'contract_until', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
