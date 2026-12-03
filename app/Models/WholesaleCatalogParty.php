<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleCatalogParty extends Model
{
    protected $table = 'b0830_party';

    protected $fillable = ['account_name', 'contact_name', 'location_name', 'approved_flag', 'source_name', 'sequence_no'];

    protected $casts = ['approved_flag' => 'boolean'];
}
