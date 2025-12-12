<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamImage extends Model
{
    use HasFactory;

    protected $table ='team_images';

    protected $fillable = [
        'team_id',
        'image'
    ];
}
