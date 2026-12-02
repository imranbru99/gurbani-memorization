<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PauriPack extends Model
{
    protected $table = 'pauri_packs';

    protected $fillable = ['bani_part', 'clean_on', 'listener_name', 'pauris', 'clean', 'attempts', 'stumble'];

    protected $casts = ['clean_on' => 'date', 'clean' => 'boolean'];
}
