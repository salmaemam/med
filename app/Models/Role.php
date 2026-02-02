<?php

namespace App\Models;

use App\Traits\ModelTrait;
use Spatie\Translatable\HasTranslations;

class   Role extends  \Spatie\Permission\Models\Role
{
    use ModelTrait;
    use HasTranslations;
    public $translatable = ['name'];

    public const DEFAULT_ROLE_SUPER_ADMIN = 'admin';
    public const DEFAULT_ROLE_CLIENT = 'client';


    protected array $filters = [
        'active' , "name" , "created_at"
    ];
   
    protected function asJson($value, $flag = JSON_UNESCAPED_UNICODE)
    {
        return json_encode($value, $flag);
    }
    # public array $definedRelations = [];
    public function scopeOfKeyword($query, $keyword)
    {
        $columns = implode(',', $this->searchable ?? []);

        if (empty($keyword) || empty($columns)) {
            return $query;
        }

        return $query->whereRaw("CONCAT_WS(' ', {$columns}) like '%{$keyword}%'");
    }

    public function scopeOfName($query, $name)
    {
        if (empty($name)) {
            return $query;
        }

        return $query->where('name->ar', 'like', "%{$name}%")
                     ->orWhere('name->en', 'like', "%{$name}%");
    }

     public function scopeOfActive($query, $active)
    {
    
        return $query->where('active',"=", $active);
                  
    }

    public function scopeOfCreated_at($query, $created_at)
    {
     
        return $query->whereDate('created_at', '=', $created_at);
    }
}
