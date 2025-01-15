<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @method static factory(int $int)
 */
class Client extends Authenticatable
{
    use Notifiable, SoftDeletes, HasFactory;

    // Defina os campos que podem ser preenchidos
    protected $fillable = ['name', 'email', 'password', 'is_active'];

    // Certifique-se de que o atributo `password` é ocultado
    protected $hidden = ['password'];

    // Caso necessário, defina as casts para os atributos
    protected $casts = [
        'is_active' => 'boolean',
    ];
}
