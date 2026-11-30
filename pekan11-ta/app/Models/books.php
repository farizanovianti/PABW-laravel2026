<?php

namespace App\Models;

use App\Models\Loans;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    protected $guarded = ['id'];

    public function loans(){
        return $this->hasMany(Loans::class);
    }

    protected $hidden = ['cover'];

    protected $appends = ['cover_url'];

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->cover
            ? url("/api/books/{$this->id}/cover")
            : null
        );
    }
}
