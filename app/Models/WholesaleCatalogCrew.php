<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleCatalogCrew extends Model
{
    protected $table = 'b0830_crew';

    protected $fillable = ['phone_no', 'hours_week', 'review_on', 'overtime_ok', 'emergency_name', 'hourly_rate'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2'];
}
