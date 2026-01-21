<?php

namespace App\Models\DataCleaning;

use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    protected $fillable = [
        'kategori',       // string (mengacu ke Type->name)
        'hargaBrand',     // integer nullable
        'durasi',         // string nullable
        'p',              // string nullable
        'l',              // string nullable
        'hargaYousee',    // integer nullable
    ];
}
