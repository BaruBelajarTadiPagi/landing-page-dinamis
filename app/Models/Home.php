<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Home extends Model
{
    use HasFactory;

    protected $table = 'home';

    protected $fillable = [
        'title',
        'title_description',
        'youtube',
    ];
    
    public function homeImages()
    {
        return $this->hasMany(HomeImage::class, 'home_id', 'id');
    }

    
}
