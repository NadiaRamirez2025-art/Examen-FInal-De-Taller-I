<?php
namespace App\Models;
use CodeIgniter\Model;

class producto_Model extends Model {
    protected $table = 'productos';
    protected $primaryKey = 'id_producto';
    protected $allowedFields = ['nombre_prod', 'imagen','categoria_id','precio','precio_vta','stock','stock_min','eliminado','unidadesVendidas'];

    public function getCategoriaP($categoria_id)
    {
        return $this->where('categoria_id', $categoria_id)->findAll();
    }

    public function getBuilderProductos(){

        $db = \Config\Database::connect();

        $builder = $db->table('productos');

        $builder->select('*');

        $builder->join('categorias', 'categorias.id_categoria = productos.categoria_id');

        return $builder;

    }

    public function getProducto($id = null){
        $builder = $this->getBuilderProductos();
        $builder->where('productos.id_producto', $id);
        $query = $builder->get();
        return $query->getRowArray();
    }

    public function updateStock($id = null, $stock_actual = null){
        $builder = $this->getBuilderProductos();
        $builder->where('productos.id_producto', $id);
        $builder->set('productos.stock', $stock_actual);
        $builder->update();
    }

    public function restarStock($id_producto)
    {
        // Lógica para restar stock en la base de datos
        $producto = $this->find($id_producto);
        if ($producto) {
            $stock_actual = $producto['stock'];
            if ($stock_actual > 0) {
                $this->update($id_producto, ['stock' => $stock_actual - 1]);
            }
        }
    }

    public function sumarStock($id_producto, $cantidad)
        {
            // Lógica para sumar stock en la base de datos
            $producto = $this->find($id_producto);
            if ($producto) {
                $stock_actual = $producto['stock'];
                $nuevo_stock = $stock_actual + $cantidad;

                // Actualizar el stock en la base de datos
                $this->update($id_producto, ['stock' => $nuevo_stock]);
            }
        }


       

}

