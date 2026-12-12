<?php

namespace App\Models;

use App\Enums\MessageStatus;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'organization',
        'subject',
        'message',
        'ip_address',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => MessageStatus::class,
        ];
    }
}
