<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserInformation extends Model
{
    use HasFactory;

        protected $table = 'user_information';

        protected $fillable = [
            'user_id',
            'phone',
            'name',
            'state',
            'city',
            'services',
            'category',
            'height_qualification',
            'about',
        ];
}
