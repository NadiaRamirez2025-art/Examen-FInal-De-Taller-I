<?php
namespace App\Models;
use CodeIgniter\Model;

class usuario_Model extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey= 'id_usuario';
    protected $allowedFields= ['nombre', 'apellido', 'email', 'usuario', 'pass', 'perfil_id', 'baja'];

    public function getUsuariosActivos()
    {
        return $this->where('baja', 'NO')
        ->where('perfil_id !=', 1) // Excluir usuarios con perfil de administrador
        ->findAll();
    }

    
 
}


