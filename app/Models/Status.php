<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    public function userr(){
        return $this->hasMany(User::class);
    }
}
