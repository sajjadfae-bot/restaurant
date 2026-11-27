<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sefaresh extends Model
{
    use HasFactory;

    protected $table = 'sefareshs';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'name',
        'status',
    ];
}
