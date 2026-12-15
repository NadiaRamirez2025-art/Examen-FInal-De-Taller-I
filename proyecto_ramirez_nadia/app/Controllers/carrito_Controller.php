<?php 
namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\usuario_Model;
Use App\Models\producto_Model;
Use App\Models\categoria_Model;
Use App\Models\ventas_cabecera_Model;
Use App\Models\ventas_detalle_Model;
  
class carrito_Controller extends BaseController
{
    public function __construct()
    {
        helper(['form','url', 'cart']);

      //llamamos al card en el constructor

        $session = session();
        $cart = \Config\Services::cart();
        $cart->contents();
    } 

    public function catalogo()
    {
        $session = session();
        
        $categoriamodel = new categoria_Model();
        $data['categorias'] = $categoriamodel->getCategorias();

        $dato = array('titulo' => 'Todos los productos');
        $productoModel = new producto_Model;
        $data['productos'] = $productoModel->orderBy('id_producto', 'DESC')->findAll();

        echo view('front/head', $dato);
        echo view('front/navbar_view');
        echo view('back/catalogo', $data);
        echo view('front/footer');
    }

    public function muestra(){
        helper(['form', 'url', 'cart']);
        $cart = \Config\Services::cart();
        $cart->contents();

        $dato = array('titulo' => 'Confirmar compra');

        $session = session();
        $nombre = $session->get('nombre');
        $perfil_id = $session->get('perfil_id');
        $email = $session->get('email');

        echo view('front/head', $dato);
        echo view('front/navbar_view');
        echo view('back/carrito_parte_view');
        echo view('front/footer');
        
    }
    public function devolver_carrito()
    {
        $session = session();
        $cart = \Config\Services::cart(); // Obtiene una instancia del servicio del carrito

        // Lógica para obtener el contenido del carrito
        return $cart ->contents();
    }

    public function remove($rowid = null)
{
    $cart = \Config\Services::cart();
    $productoModel = new producto_Model();

    // Obtener los ítems del carrito
    $items = $cart->contents();

    // Si $rowid no está especificado, eliminar todos los productos del carrito
    if ($rowid === null) {
        // Recorrer todos los ítems del carrito
        foreach ($items as $item) {
            $id_producto = $item['id'];
            $cantidad = $item['qty'];

            // Actualizar el stock en la base de datos
            $productoModel->sumarStock($id_producto, $cantidad); // Pasar la cantidad de productos eliminados
        }

        // Vaciar el carrito
        $cart->destroy();
    } else {
        // Buscar el producto en el carrito por el rowid
        foreach ($items as $item) {
            if ($item['rowid'] === $rowid) {
                $id_producto = $item['id'];
                $cantidad = $item['qty'];

                // Actualizar el stock en la base de datos
                $productoModel->sumarStock($id_producto, $cantidad); // Pasar la cantidad de productos eliminados

                // Eliminar el producto del carrito
                $cart->remove($rowid);
                break; // Salir del bucle una vez encontrado el producto
            }
        }
    }

    session()->setFlashdata('success', ' Se eliminó un producto de la lista de compras!'); 

    return redirect()->back();
}

/* public function add()
{
    $session = session();
    $cart = \Config\Services::cart();
    $request = \Config\Services::request();

    if (!$session->get('id_usuario')) {
        $session->setFlashdata('error', 'Necesitas estar logueado para agregar productos al carrito.');
        return redirect()->back()->withInput();
    }

    $id_producto = $request->getPost('id_producto');
    $nombre_prod = $request->getPost('nombre_prod');
    $precio_vta = $request->getPost('precio_vta');
    $imagen      = $request->getPost('imagen'); 

    $cart->insert(array(
        'id'      => $id_producto,
        'qty'     => 1,
        'price'   => $precio_vta,
        'name'    => $nombre_prod,
        'options' => array('imagen' => $imagen) 
    ));

    $productoModel = new producto_Model();
    $productoModel->restarStock($id_producto);

    return redirect()->back()->withInput();
}*/

public function add()
{
    $session = session();
    $cart = \Config\Services::cart();
    $request = \Config\Services::request();

    if (!$session->get('id_usuario')) {
        $session->setFlashdata('error', 'Necesitas estar logueado para agregar productos al carrito.');
        return redirect()->back()->withInput();
    }

    $id_producto = $request->getPost('id_producto');
    $productoModel = new producto_Model();
    $producto = $productoModel->getProducto($id_producto);

    if (!$producto || $producto['stock'] < 1) {
        $session->setFlashdata('error', 'Producto sin stock.');
        return redirect()->back();
    }

    // Se toman los datos de la base, no del formulario (el usuario podría alterar el precio)
    $rowid = $cart->insert(array(
        'id'      => $producto['id_producto'],
        'qty'     => 1,
        'price'   => $producto['precio_vta'],
        'name'    => $producto['nombre_prod'],
        'options' => array('imagen' => $producto['imagen'])
    ));

    if (!$rowid) {
        $session->setFlashdata('error', 'No se pudo agregar "' . $producto['nombre_prod'] . '" al carrito.');
        return redirect()->back();
    }

    // El stock solo se descuenta si el producto realmente entró al carrito
    $productoModel->restarStock($id_producto);

    return redirect()->back();
}

    

    public function actualiza_carrito()
    {
    $cart = \Config\Services::cart();
    $request = \Config\Services::request();

    $cart->update(array(
        'id' => $request->getPost('id_producto'),
        'qty' => 1,
        'price' => $request->getPost('precio_vta'),
        'name' => $request->getPost('nombre_prod'),
    ));

    
    return redirect()->back()->withInput();
}
/*
public function carrito_comprar()
{
    $cart = \Config\Services::cart();
    $productos = $cart->contents();
    $request = \Config\Services::request();
    $montoTotal = 0;

    foreach($productos as $producto)
    {
        $montoTotal+= $producto["price"] * $producto["qty"];

    }

    $ventaCabecera = new ventas_cabecera_Model();
    $idcabecera = $ventaCabecera->insert(["total_venta" => $montoTotal, "usuario_id" =>  session()->get('id_usuario')]);

    $ventaDetalle = new ventas_detalle_Model();
    $productomodel = new producto_Model();
    
    foreach($productos as $producto)
    {
        $ventaDetalle->insert(["venta_id" => $idcabecera, "producto_id" => $producto["id_producto"], "stock" => $producto["qty"], "precio" => $producto["price"]]);
        $productomodel->update($producto["id_producto"], ["stock" => $producto["qty"] - $producto["qty"] ]);
    }


}*/

public function borrar_carrito()
{
    // Obtener el servicio del carrito
    $cart = \Config\Services::cart();

    // Obtener todos los ítems del carrito
    $items = $cart->contents();

    // Si el carrito está vacío, redirigir a alguna página (opcional)
    if (empty($items)) {
        return redirect()->to(base_url('muestro'));
    }

    // Modelo de Producto
    $productModel = new producto_Model();

    // Iterar sobre los ítems del carrito
    foreach ($items as $item) {
        $id_producto = $item['id'];
        $cantidad = $item['qty'];

        // Obtener el producto y su stock actual
        $producto = $productModel->find($id_producto);
        if ($producto) {
            $stock_actual = $producto['stock'];

            // Actualizar el stock en la base de datos
            $nuevo_stock = $stock_actual + $cantidad;
            $productModel->update($id_producto, ['stock' => $nuevo_stock]);
        }

        // Remover el producto del carrito
        $cart->remove($item['rowid']);
    }

    // Redirigir a donde desees
    session()->setFlashdata('success', 'Su compra fue realizada con EXITO!');
    return redirect()->to(base_url('muestro'));
    }
 
 }



