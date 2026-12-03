<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleCatalogDiary extends Model
{
    protected $table = 'b0830_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'entry_body', 'witness_name', 'public_flag', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean'];
}
