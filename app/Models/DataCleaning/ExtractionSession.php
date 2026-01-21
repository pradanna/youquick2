<?php

namespace App\Models\DataCleaning;

use Illuminate\Database\Eloquent\Model;

class ExtractionSession extends Model
{
    protected $table = 'doc_sessions';

    // client mengirim id custom
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'file_name',
        'page_range',
        'stats',
        'rows',
        'stats_rows',
        'stats_duration_ms',
        'left_count',
        'right_count',
        'layout',
        'version',
    ];

    protected $casts = [
        'stats'  => 'array',
        'rows'   => 'array',
        'layout' => 'array',
    ];
}
