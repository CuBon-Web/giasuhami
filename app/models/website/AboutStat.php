<?php

namespace App\models\website;

use Illuminate\Database\Eloquent\Model;

class AboutStat extends Model
{
    protected $table = 'about_stats';
    protected $fillable = ['value', 'suffix', 'label', 'sort', 'status'];
}
