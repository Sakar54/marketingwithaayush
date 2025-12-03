<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConversionEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_name', 'event_id', 'pixel_id', 'user_agent', 'ip_address',
        'fbp', 'fbc', 'user_data', 'custom_data', 'source_url',
        'sent_to_meta', 'meta_response'
    ];

    protected $casts = [
        'user_data' => 'array',
        'custom_data' => 'array',
        'meta_response' => 'array',
        'sent_to_meta' => 'boolean',
    ];
}
