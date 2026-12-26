<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModerationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'app_id',
        'app_name_snapshot',
        'admin_user_id',
        'action',
        'reason',
        'notified_email',
        'email_error',
    ];

    protected $hidden = [];

    protected $casts = [
        'notified_email' => 'boolean',
    ];

    public function app()
    {
        return $this->belongsTo(App::class)->withTrashed();
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_user_id');
    }
}

