<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemoryVerse extends Model
{
    protected $table = 'memory_verses';

    protected $fillable = ['verse_ref', 'clean_on', 'translation', 'attempts', 'clean', 'pack_name', 'stumble'];

    protected $casts = ['clean_on' => 'date', 'clean' => 'boolean'];
}
