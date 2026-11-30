<?php

namespace App\Models;

use App\Models\Books;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Loans extends Model
{
    protected $guarded = ['id'];

    public function books(){
        return $this->belongsTo(Books::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
