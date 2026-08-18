<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuthorModel extends Model
{
    protected $table = 'authors';

    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'twitter',
        'latest_article_published', 
    ];
}