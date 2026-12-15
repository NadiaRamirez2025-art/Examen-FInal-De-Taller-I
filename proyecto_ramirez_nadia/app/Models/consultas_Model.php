<?php
namespace App\Models;
use CodeIgniter\Model;

class consultas_Model extends Model {
    protected $table = 'mensajes';
    protected $primaryKey = 'id_mensaje';
    protected $allowedFields = ['usuario','fecha_envio', 'fuente','nombre_emisor','apellido','email','mensaje','motivo','estado', 'respondido'];

    public function obtener_consultas()
    {
        return $this->findAll(); 
    }

}


