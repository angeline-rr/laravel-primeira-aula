<?php

namespace App\Models;

use \Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model {
    use SoftDeletes;

    public function alunos() {
        return $this->hasMany('App\Models\Aluno');
    }
}
