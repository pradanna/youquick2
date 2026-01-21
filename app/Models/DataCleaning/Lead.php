<?php

namespace App\Models\DataCleaning;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'no',
        'kota',
        'company_name',
        'produk_type',
        'adress',            // ejaan sesuai tabel (ADRESS)
        'phone_number',
        'email',
        'website',
        'social_media',
        'pic',
        'kontak',
        'tgl_call',
        'status_keterangan',
        'pic_internal',
        'foll_up',
        'visit',
        'penawaran',
        'dealing',
        // kolom tambahan UI
        'ui_keterangan',
        'provinsi',
        'telemarketing_name',
    ];

    protected $casts = [
        'tgl_call' => 'date',
    ];
}
