<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookPage extends Model
{
    protected $fillable = [
        'page_number',
        'title',
        'summary',
        'marker_code',
        'is_ar_ready',
    ];
}