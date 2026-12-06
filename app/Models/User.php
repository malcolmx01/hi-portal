<?php

namespace App\Models;


use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laratrust\Traits\LaratrustUserTrait;
use Nicolaslopezj\Searchable\SearchableTrait;
use Spatie\Activitylog\Traits\LogsActivity;
use Webpatser\Uuid\Uuid;

class User extends Authenticatable implements MustVerifyEmail
{
    use LaratrustUserTrait;
    use Notifiable;
    use SoftDeletes;
    use SearchableTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
   protected $guarded = [''];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $searchable = [
        'columns' => [
            'users.first_name' => 10,
            'users.last_name' => 10,
            'users.email' => 10
        ]
    ];


    public static function boot()
    {
         parent::boot();
         self::creating(function($model){
             $model->uuid = self::generateUuid();
         });
    }
    public static function generateUuid()
    {
         return Uuid::generate();
    }

    public function scopeIsActive($query)
    {
        return $query->where('isactive',1);
    }

    public function scopeExceptSuperAdmin($query)
    {
        return $query->where('id',"!=",1);
    }

    public function scopeissupervisor($query)
    {
        return $query->where('issupervisor',1);
    }

    public function project()
    {
        return $this->belongsTo('App\Models\Project')->withDefault();
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function sups()
    {
        return $this->belongsTo('App\Models\User', 'sups_id')->withDefault();
    }

    public function budgetholdersups()
    {
        return $this->hasMany('App\Models\User', 'sups_id');
    }

    public function threshold()
    {
        return $this->hasOne('App\Models\BudgetThreshold','user_id')->withDefault();
    }

    public function createdAt()
    {
        return date('Y-m-d', strtotime($this->created_at));
    }

}
