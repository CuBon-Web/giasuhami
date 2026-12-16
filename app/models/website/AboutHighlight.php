<?php

namespace App\models\website;

use Illuminate\Database\Eloquent\Model;

class AboutHighlight extends Model
{
    protected $table = 'about_highlights';
    protected $fillable = ['title', 'description', 'sort', 'status'];
}
