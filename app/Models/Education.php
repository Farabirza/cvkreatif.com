<?php

namespace App\Models;

use App\Traits\GenerateUuid;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory, GenerateUuid;
    protected $table = "educations";
    protected $guarded = [
        'id'
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
