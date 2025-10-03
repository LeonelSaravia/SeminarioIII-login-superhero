<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\Usuario;

class UsuarioController extends BaseController{

  public function login (){

    //"Sesiones flash" _> 1 solicitud
    $sesion = session();

    //Recuperar el nombrte del usuario y la contraseña escriton en el formulario
    $nomusuario = $this->request->getPost('nomusuario'); //name
    $claveacceso = $this->request->getPost('claveacceso'); //name
    
    $usuario = new Usuario();
    $data = $usuario->getUser($nomusuario);

    //Validar si existe el usuario
    if (!$data) {
      $sesion->setFlashdata('error_nomuser','No existe el Usuario'.$nomusuario);
      return redirect()->to(base_url());
    }

    //Si llegamos hasta aqui;es porque Si existe el registro
    //Validaremos la contraseña
    $claveEncriptada = $data['claveacceso'];


    if (!password_verify($claveacceso, $claveEncriptada)){
      $sesion->setFlashdata('error_password', 'Clave incorrecta');
      return redirect()->to(base_url());
    }

    //El usuario inicia sesión CORRECTAMENTE
    return redirect()->to(base_url('/dashboard'));
  }

}