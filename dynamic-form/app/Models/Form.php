<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    protected $fillable = ['title', 'description'];

    public function fields()
    {
        return $this->hasMany(FormField::class)->orderBy('order');
    }

    public function entries()
    {
        return $this->hasMany(FormEntry::class);
    }
}
