<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'first_name',
        'last_name',
        'middle_name',
        'email',
        'birth_date',
        'status_id',
    ];

    public function status()
    {
        return $this->belongsTo(Status::class)->withDefault([
            'display_name' => 'No status',
        ]);
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }
}