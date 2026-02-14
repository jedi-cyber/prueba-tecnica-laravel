<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    use HasFactory;

    protected $fillable = ['subject', 'recipient', 'body', 'status', 'user_id'];

    protected $casts = [
        'status' => 'string',
    ];

    // Relación inversa con usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}