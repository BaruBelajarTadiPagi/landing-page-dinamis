<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'service';

    protected $fillable = [
        'title',
        'title_description',
    ];

    public function serviceImages()
    {
        return $this->hasMany(ServiceImage::class, 'service_id', 'id')->orderBy('order_by', 'asc');
    }
}
