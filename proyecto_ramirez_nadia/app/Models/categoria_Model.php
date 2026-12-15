<?php
namespace App\Models;
use CodeIgniter\Model;

class categoria_Model extends Model
{
    protected $table = 'categorias';
    protected $primaryKey= 'id_categoria';
    protected $allowedFields= ['descripcion', 'img', 'categoria_eliminada'];

    public function getCategorias(){
        return $this->findAll();
    }

}