<?php
namespace App\Controllers;
use CodeIgniter\Controller;
Use App\Models\producto_Model;
Use App\Models\usuario_Model;
Use App\Models\ventas_cabecera_Model;
Use App\Models\ventas_detalle_Model;

class ventas_Controller extends Controller{
     public function __construct()
    {
        helper(['form','url', 'cart']);

        $session = session();
        $cart = \Config\Services::cart();
        $cart->contents();
    } 

    public function registrar_venta()
{
    $session = session();

    // 1. Validar forma de pago
    $forma_pago = $this->request->getPost('forma_pago');
    $formas_validas = ['efectivo', 'transferencia', 'tarjeta_credito', 'tarjeta_debito'];
    if (!in_array($forma_pago, $formas_validas)) {
        $session->setFlashdata('mensaje', 'Seleccioná una forma de pago válida');
        return redirect()->back();
    }

    require_once(APPPATH . 'Controllers/Carrito_controller.php');
    $cart = new carrito_Controller();
    $carrito_contents = $cart->devolver_carrito();

    if (empty($carrito_contents)) {
        $session->setFlashdata('mensaje', 'El carrito está vacío');
        return redirect()->to(base_url('muestro'));
    }

    $ventas        = new ventas_cabecera_Model();
    $detalleventas = new ventas_detalle_Model();
    $producto      = new producto_Model();

    // 2. Verificar stock de TODOS los productos antes de guardar nada
    foreach ($carrito_contents as $row) {
        $producto_actual = $producto->getProducto($row['id']);

        if ($row['qty'] > $producto_actual['stock']) {
            $session->setFlashdata('mensaje', 'No hay suficiente stock para "' . $row['name'] . '"');
            return redirect()->to(base_url('muestro'));
        }
    }

    // 3. Calcular total
    $total = 0;
    foreach ($carrito_contents as $row) {
        $total += $row['subtotal'];
    }

    // 4. Guardar todo en una transacción
    $db = \Config\Database::connect();
    $db->transStart();

    $venta_id = $ventas->insert([
        'usuario_id'  => $session->get('id_usuario'),
        'total_venta' => $total,
        'forma_pago'  => $forma_pago
    ]);

    foreach ($carrito_contents as $row) {
        $detalleventas->insert([
            'venta_id'    => $venta_id,
            'producto_id' => $row['id'],
            'cantidad'    => $row['qty'],
            'precio'      => $row['subtotal']
        ]);

        $producto_actual = $producto->getProducto($row['id']);
        $producto->updateStock($row['id'], $producto_actual['stock'] - $row['qty']);
    }

    $db->transComplete();

    if ($db->transStatus() === false) {
        $session->setFlashdata('mensaje', 'Ocurrió un error al registrar la venta');
        return redirect()->to(base_url('muestro'));
    }

    $cart->borrar_carrito();

    $session->setFlashdata('success', 'Venta registrada exitosamente. ¡Gracias por tu compra!');
    return redirect()->to(base_url('muestro'));
}

  public function ver_facturas_usuario(){
    $session = session();
    $userId = $session->get('id_usuario'); 

    $ventasModel = new ventas_cabecera_Model();
    //$ventas = $ventasModel->where('usuario_id', $userId)->orderBy('id', 'DESC')->findAll();
    $data['ventas']= $ventasModel->findAll();
    // Cargar el modelo de detalles de ventas
    $ventasDetalleModel = new ventas_detalle_Model();
    $ventasDetalles = $ventasDetalleModel->orderBy('id_detalle', 'DESC')->findAll();


    $productosModel = new producto_Model();
    $productos = $productosModel->findAll();

    // Convertir los detalles de ventas en un arreglo asociativo por venta ID
    $data['ventas_detalle'] = [];
    foreach ($ventasDetalles as $ventaDato) {
        $data['ventas_detalle'][$ventaDato['venta_id']][] = $ventaDato;
    }

    // Convertir los productos en un arreglo asociativo por producto ID
    $data['productos'] = [];
    foreach ($productos as $producto) {
        $data['productos'][$producto['id_producto']] = $producto;
    }

  
    $data['titulo'] = "Todas mis compras";

    // Cargar las vistas con los datos
    echo view('front/head', $data);
    echo view('front/navbar_view');
    echo view('back/lista_ventas_view', $data);
    echo view('front/footer');
}
/*
public function ver_ventas() {
    $data['titulo'] = 'Registro Ventas';  
    
    $v_ventas_cabecera_model = new ventas_cabecera_Model();
    
    $data['v_ventas_cabecera'] = $v_ventas_cabecera_model->getVentasConNombre();

    echo view('front/head', $data);
    echo view('front/navbar_view');
    echo view('back/venta_detalle_view', $data);
    echo view('front/footer');


}
*/

public function ver_ventas() {
    $filtros = [
        'desde'      => $this->request->getGet('desde'),
        'hasta'      => $this->request->getGet('hasta'),
        'usuario'    => trim($this->request->getGet('usuario') ?? ''),
        'forma_pago' => $this->request->getGet('forma_pago'),
    ];

    // Si las fechas están al revés, se intercambian
    if ($filtros['desde'] && $filtros['hasta'] && $filtros['desde'] > $filtros['hasta']) {
        [$filtros['desde'], $filtros['hasta']] = [$filtros['hasta'], $filtros['desde']];
    }

    $model = new ventas_cabecera_Model();
    $data['titulo']            = 'Registro Ventas';
    $data['filtros']           = $filtros;
    $data['v_ventas_cabecera'] = $model->getVentasFiltradas($filtros);

    echo view('front/head', $data);
    echo view('front/navbar_view');
    echo view('back/venta_detalle_view', $data);
    echo view('front/footer');
}


   public function ver_venta_detalle($id = null) {
     $venta_cabecera = new ventas_cabecera_Model();
     $venta_cabecera = $venta_cabecera->where('id_cabecera', $id)->first();
 
     $v_usuario = new usuario_Model();
     $v_usuario = $v_usuario->where('id_usuario', $venta_cabecera['usuario_id'])->findAll();
 
     $venta_detalle = new ventas_detalle_Model();
     $producto = new producto_Model();
 
     $data = array(
       'titulo' => 'Compra Finalizada',
       'ventas_detalle' => $venta_detalle->findAll(),
       'productos' => $producto->orderBy('id_producto', 'DESC')->findAll(),
       'total' => $venta_cabecera['total_venta'],
     );
 
     $data['perfil_id'] = $v_usuario[0]['id_usuario'];
     $data['nombre_apellido'] = $v_usuario[0]['nombre'] . " " . $v_usuario[0]['apellido'];
     $data['cabecera_id'] = $id;
 
     
     return view('back/detalle_venta_contenido', $data);
   }


}

