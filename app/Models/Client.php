<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $table = 'client';

    protected $fillable = [
        'name',
    ];

    public function clientImages()
    {
        return $this->hasMany(ClientImage::class, 'client_id', 'id');
    }
}
