<?php

namespace App\Models;

use App\Traits\GenerateUuid;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    use HasFactory, GenerateUuid;
    protected $guarded = [
        'id'
    ];
    public function config()
    {
        return $this->belongsTo(Config::class, 'theme_id');
    }
}
