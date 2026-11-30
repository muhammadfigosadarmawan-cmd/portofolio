<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = ['type', 'title', 'institution', 'period', 'description', 'order'];
}
