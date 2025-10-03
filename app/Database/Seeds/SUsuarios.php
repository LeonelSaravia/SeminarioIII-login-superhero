<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SUsuarios extends Seeder
{
    public function run()
    {
        //1. Registro(s)
        $data = [[
            'apellidos' => 'Saravia Saravia',
            'nombres'   => 'Adrian Leonel', 
            'nomusuario'   => 'Leo',
            'claveacceso'=> password_hash('admin789*', PASSWORD_DEFAULT),
            'nivelacceso'  => 'ADMIN',
            'create_at' => date('Y-m-d H:i:s'),
            'update_at'  =>  null,
        ],
        [
            'apellidos' => 'Uceda Alfaro',
            'nombres'   => 'Peter David', 
            'nomusuario'   => 'Alfa',
            'claveacceso'=> password_hash('User789*', PASSWORD_DEFAULT),
            'nivelacceso'  => 'USER',
            'create_at' => date('Y-m-d H:i:s'),
            'update_at'  =>  null,
        ]
    ];

        //2. Insertar la tabla
        $this->db->table('usuarios')->insertBatch($data);
    }
}
