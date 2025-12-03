<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    //daftar softdeletes
    use SoftDeletes;
    protected $fillable = ['name', 'location'];

    //fungsi relasi,karna one to many,namanya jamak
    public function schedules()
    {
        // pedefinisiaan jenis realasi (oneto one / one to many)
        return $this->hasMany(Schedule::class);
    }
}
