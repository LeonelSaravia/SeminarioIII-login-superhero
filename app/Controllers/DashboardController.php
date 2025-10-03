<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\ReporteAlignment;

class DashboardController extends BaseController{

  public function index(){
    return view ('dashboard');
  }

  //Retorna una vista
  public function getInforme1(){
    return view('dashboard/informe1');
  }

  //Retorna una vista
  public function getInforme2(){
    return view('dashboard/informe2');
  }

  public function getInforme3(){
    return view('dashboard/informe3');
  }

  //Retorna JSON que requiere la vista
  public function getDataInforme2(){
    $this->response->setContentType("application/json");

    //Popularidad (consulta BD...)
    $data = [
      ["superhero" => "Batman", "popularidad" => 50],
      ["superhero" => "Ben10", "popularidad" => 10],
      ["superhero" => "Goku", "popularidad" => 60],
      ["superhero" => "Spiderman", "popularidad" => 15],
      ["superhero" => "Puka", "popularidad" => 5]
    ];

    //En caso no encontramos datos...
    if (!$data){
      return $this->response->setJSON([
        'success'   => false,
        'message'   => 'No encontramos super héroes',
        'resumen'   => []
      ]);
    }

    //sleep(3);
    //Datos encontramos, enviando JSON...
    return $this->response->setJSON([
      'success'   => true,
      'message'   => 'Popularidad',
      'resumen'   => $data
    ]);

  }

  public function getDataInforme3(){
    $this->response->setContentType("application/json");

    $reporteAlignment = new ReporteAlignment(); //MODELO
    $data = $reporteAlignment->findAll(); //SELECT * FROM vista

    //En caso no encontramos datos...
    if (!$data){
      return $this->response->setJSON([
        'success'   => false,
        'message'   => 'No encontramos super héroes',
        'resumen'   => []
      ]);
    }

    //Datos encontramos, enviando JSON...
    return $this->response->setJSON([
      'success'   => true,
      'message'   => 'Alineaciones',
      'resumen'   => $data
    ]);
  }

  //Memoria caché = CPU, HDD, SOFTWARE
  public function getDataInforme3Cache(){
    $this->response->setContentType("application/json");

    //Clave única = identificar al conjunto de datos
    $cacheKey = 'resumenAlignment';

    //Obtener los datos de la memoria caché
    $data = cache($cacheKey);

    if ($data == null){
      $reporteAlignment = new ReporteAlignment(); //MODELO
      $data = $reporteAlignment->findAll(); //SELECT * FROM vista

      //Escribir la nueva memoria caché
      cache()->save($cacheKey, $data, 3600); //HORA
    }


    //En caso no encontramos datos...
    if (!$data){
      return $this->response->setJSON([
        'success'   => false,
        'message'   => 'No encontramos super héroes',
        'resumen'   => []
      ]);
    }

    //Datos encontramos, enviando JSON...
    return $this->response->setJSON([
      'success'   => true,
      'message'   => 'Alineaciones',
      'resumen'   => $data
    ]);
  }

  

}