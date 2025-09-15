<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuario';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nome',
        'email',
        'senha',
        'foto_perfil',
        'endereco',
        'apelido',
        'preferencia_nome_apelido'
    ];
}