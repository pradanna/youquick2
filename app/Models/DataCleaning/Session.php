<?php

namespace App\Models\DataCleaning;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    public $incrementing = false;     // id string
    protected $keyType = 'string';
    protected $fillable = [
        'id','file_name','page_range','stats_rows','stats_duration_ms'
    ];

    public function rows() { return $this->hasMany(SessionRow::class); }
}

