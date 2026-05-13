<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Notifikasi extends Model
{
    use HasUuids;

    protected $table = 'notifikasis';

    protected $fillable = [
        'type','notifiable_type','notifiable_id','data','read_at'
    ];
}