<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $table = 'setting';

    protected $fillable = [
        'linkedin',
        'facebook',
        'phone',
        'instagram',
        'address1',
        'address2',
        'email1',
        'email2',
        'phone_admin1',
        'phone_admin2'
    ];
}
