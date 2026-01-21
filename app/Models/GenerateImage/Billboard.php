<?php

namespace App\Models\GenerateImage;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Billboard extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_type', 'vendor_image',
        'vendor_name','vendor_whatsapp',
        'media_type','title','width_m','height_m','faces','orientation',
        'address','city','province','view_desc',
        'latitude','longitude','maps_link',
        'notes',
         'arrow_angle',
        'sv_heading','sv_pitch','sv_zoom',
         'streetview_image',
         'arrows',
         'map_latitude', 'map_longitude', 'map_zoom',
         'validation_box',
    ];

    protected $casts = [
        'arrows' => 'array',
        'validation_box' => 'array',
    ];
}
