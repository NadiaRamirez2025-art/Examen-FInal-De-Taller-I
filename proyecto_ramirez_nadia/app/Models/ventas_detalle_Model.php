<?php
namespace App\Models;
use CodeIgniter\Model;

class ventas_detalle_Model extends Model{
    protected $table = 'ventas_detalle';
    protected $primaryKey= 'id_detalle';
    protected $allowedFields= ['venta_id', 'producto_id', 'cantidad', 'precio'];
    
    public function getDetalles($id = null, $id_usuario = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('ventas_detalle');
        $builder->select('*');
        $builder->join('ventas_cabecera', 'ventas_cabecera.id_cabecera = ventas_detalle.id_detalle');
        $builder->join('productos','productos.id_producto = ventas_detalle.producto_id');
        $builder->join('usuarios', 'usuarios.id_usuario = ventas_cabecera.usuario_id');
        if($id != null){
            $builder->where('ventas_cabecera.id', $id); 
        }
        $query = $builder->get();
        return $query->getResultArray();
    }

}