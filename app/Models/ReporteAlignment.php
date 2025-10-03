<?php

namespace App\Models;
use CodeIgniter\Model;

class ReporteAlignment extends Model{

  protected $table = 'view_superhero_alignment'; //vista
  protected $primaryKey = 'alignment';
  protected $returnType = 'array';
  protected $allowedFields = [];

}