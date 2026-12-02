<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftIdea extends Model
{
    protected $table = 'gift_ideas';

    protected $fillable = ['person', 'occasion', 'idea', 'bought'];

    protected $casts = ['bought' => 'boolean'];
}
