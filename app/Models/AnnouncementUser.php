<?php

namespace App\Models;

use App\Models\User;
use App\Models\Announcement;
use Illuminate\Database\Eloquent\Model;

class AnnouncementUser extends Model
{
    protected $guarded = [];

    # Relations 

    public function announcement()
    {
        return $this->belongsTo(Announcement::class, 'announcement_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    

}
