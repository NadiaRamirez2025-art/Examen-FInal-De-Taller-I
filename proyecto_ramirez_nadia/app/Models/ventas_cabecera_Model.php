<?php
namespace App\Models;
use CodeIgniter\Model;

class ventas_cabecera_Model extends Model{
    protected $table = 'ventas_cabecera';
    protected $primaryKey= 'id_cabecera';
 //   protected $allowedFields= ['fecha', 'usuario_id', 'total_venta'];
    protected $allowedFields = ['usuario_id', 'total_venta', 'forma_pago'];

   
  
public function getVentasConNombre() {
     $db = \Config\Database::connect();
    $builder = $this->db->table('ventas_cabecera'); 
    $builder->select('ventas_cabecera.*, usuarios.nombre, usuarios.apellido');
    $builder->join('usuarios', 'usuarios.id_usuario = ventas_cabecera.usuario_id');
    $query = $builder->get();
    return $query->getResultArray();
}

public function getVentasFiltradas(array $f = [])
{
    $b = $this->db->table('ventas_cabecera')
        ->select('ventas_cabecera.*, usuarios.nombre, usuarios.apellido, usuarios.usuario, usuarios.email')
        ->join('usuarios', 'usuarios.id_usuario = ventas_cabecera.usuario_id');

    if (!empty($f['desde'])) {
        $b->where('DATE(ventas_cabecera.fecha) >=', $f['desde']);
    }
    if (!empty($f['hasta'])) {
        $b->where('DATE(ventas_cabecera.fecha) <=', $f['hasta']);
    }
    if (!empty($f['usuario'])) {
        // Busca en nombre, apellido, usuario o email
        $b->groupStart()
            ->like('usuarios.nombre', $f['usuario'])
            ->orLike('usuarios.apellido', $f['usuario'])
            ->orLike('usuarios.usuario', $f['usuario'])
            ->orLike('usuarios.email', $f['usuario'])
          ->groupEnd();
    }
    if (!empty($f['forma_pago'])) {
        $b->where('ventas_cabecera.forma_pago', $f['forma_pago']);
    }

    return $b->orderBy('ventas_cabecera.id_cabecera', 'DESC')->get()->getResultArray();
}






  }




