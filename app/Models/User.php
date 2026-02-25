<?php

namespace App\Models;

use App\Traits\GenerateUuid;
use App\Models\Role;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, GenerateUuid;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [
        'id'
    ];
    
    // get 'user' role_id
    public function get_role_user() {
        if(!Role::where('name', 'user')->first()) {
            $create_role = Role::create(['name'=>'user']);
        }
        $role = Role::where('name', 'user')->first();
        return $role->id;
    }

    // boot function
    protected static function boot() {
        parent::boot();

        static::creating( function($model) {
            $model->role_id = $model->get_role_user();
        });
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
    public function config()
    {
        return $this->hasOne(Config::class);
    }
    public function preference()
    {
        return $this->hasOne(Preference::class);
    }
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }
    public function education()
    {
        return $this->hasMany(Education::class);
    }
    public function certificate_training()
    {
        return $this->hasMany(Certificate_training::class);
    }
    public function work_history()
    {
        return $this->hasMany(Work_history::class);
    }
    public function experience()
    {
        return $this->hasMany(Experience::class);
    }
    public function skill()
    {
        return $this->hasMany(Skill::class);
    }
    public function portfolio()
    {
        return $this->hasMany(Portfolio::class);
    }
    public function feedback()
    {
        return $this->hasMany(feedback::class);
    }
    public function log_visit()
    {
        return $this->hasMany(Log_visit::class);
    }
}
