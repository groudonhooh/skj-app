<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntryValue extends Model
{
    protected $fillable = ['form_entry_id', 'form_field_id', 'value'];

    public function entry()
    {
        return $this->belongsTo(FormEntry::class, 'form_entry_id');
    }

    public function field()
    {
        return $this->belongsTo(FormField::class, 'form_field_id');
    }
}
