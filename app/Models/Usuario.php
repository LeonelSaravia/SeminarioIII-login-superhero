<?php

namespace App\Models;
use CodeIgniter\Model;


class Usuario extends Model {
  protected $table = 'usuarios';

  //Campo de auditoría
  protected $createField = 'create_at'; //create_at DATETIME DEFAULT NOW(); <<< SQL
  protected $updateField = 'update_at'; // CI4 actualizará este campo cuando detecte UPDATE

  /**
   * Esta función retorna el reguistro del nombre del usuario indicado
   * @param mixed $nomusuario
   * @return void
   */

  public function getUser ($nomusuario = ''): array|object|null 
  {
    $usuario = $this->where('nomusuario', $nomusuario) ->first();
    return $usuario;
  }
}