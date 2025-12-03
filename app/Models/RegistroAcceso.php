<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RegistroAcceso extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ip',
        'fecha_hora'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
