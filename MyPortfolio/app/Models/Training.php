<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory;

    protected $table = 'training';

    protected $fillable = [
        'title',
        'institution',
        'certificate',
        'completion_date',
        'description',
    ];

    protected $casts = [
        'completion_date' => 'date',
    ];
}
