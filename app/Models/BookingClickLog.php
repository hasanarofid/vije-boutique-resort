<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingClickLog extends Model
{
    protected $fillable = [
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_content',
        'utm_term',
        'gclid',
        'fbclid',
        'source_page',
        'room_name',
        'check_in',
        'check_out',
        'guests_count',
        'target_url',
        'ip_address',
        'user_agent',
    ];
}
