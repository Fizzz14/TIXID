<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = ['movie_id', 'cinema_id', 'hours', 'price'];

    // memanggil relasi cinema ,schedule mempunyai FK cinema
    // karna one (cinema) to many (schedule),maka nama fungsi nya tunggal
    public function cinema()
    {
        // untuk table yg memegang fk gunakan ini
        return $this->belongsTo(Cinema::class);
    }

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function casts():array
    {
        return[
            'hours' => 'array',
        ];
    }
}
