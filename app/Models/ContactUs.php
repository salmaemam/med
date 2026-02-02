<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model
{
     use ModelTrait;
   
    protected $guarded =['id'];

    
    protected array $filters = ['name', 'email', 'phone', 'isReply', 'messageType'];

    public function scopeOfName($query, $keyword)
    {
        return $query->where('name', 'LIKE', "%{$keyword}%");
    }

    public function scopeOfPhone($query, $keyword)
    {
        return $query->where('phone', 'LIKE', "%{$keyword}%");
    }

    public function scopeOfEmail($query, $keyword)
    {
        return $query->where('email', 'LIKE', "%{$keyword}%");
    }

    public function scopeOfIsReply($query, $keyword)
    {
        return $query->where('is_reply', $keyword);
    }

    public function scopeOfMessageType($query, $keyword)
    {
        return $query->where('message_type', $keyword);
    }
}
