<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    /**
     * Kolom-kolom yang DIIZINKAN untuk diisi secara massal.
     * Kolom 'is_read' SENGAJA tidak dimasukkan ke fillable agar pengunjung
     * tidak bisa memanipulasi status baca pesan dari request HTTP!
     */
    protected $fillable = [
        'sender_name',
        'sender_email',
        'subject',
        'body',
    ];

    /**
     * Type casting atribut model.
     */
    protected $casts = [
        'is_read' => 'boolean',
    ];
}
