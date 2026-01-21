<?php

namespace App\Models\DataCleaning;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SessionRow extends Model
{
    protected $fillable = [
        'session_id','city','media_type','addr','p','l','orient',
        'jenis','vendor','pic','cost'
    ];
    public function session(){ return $this->belongsTo(Session::class); }
}
