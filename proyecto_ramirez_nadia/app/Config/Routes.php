<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);
 
/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('/principal', 'Home::index');
$routes->get('/quienesSomos', 'Home::quienesSomos');
$routes->get('/terminosyUsos', 'Home::terminosyUsos');
$routes->get('/contacto', 'Home::contacto');
$routes->get('/comercializacion', 'Home::comercializacion');
$routes->get('/', 'Home::index');



/**
 * Rutas del Registro de Usuarios
 */
$routes->get('/registro', 'usuario_Controller::create');
$routes->post('/enviar-form', 'usuario_Controller::formValidation');

/*Rutas para editar perfil usuario*/ 
$routes->get('/mi_perfil', 'usuario_Controller::perfil', ['filter' => 'auth']);
$routes->post('/mi_perfil/usuario', 'usuario_Controller::actualizar_usuario', ['filter' => 'auth']);
$routes->post('/mi_perfil/password', 'usuario_Controller::cambiar_password', ['filter' => 'auth']);

/**
 * Rutas del Login
 */
$routes->get('/login','login_Controller::login');
$routes->post('/enviarlogin','login_Controller::auth');
$routes->get('/logout', 'login_Controller::logout');
$routes->get('panel_admin', 'usuario_Controller::panel_admin');

/**
 * Rutas Producto
 */

 $routes->get('estado_producto/(:num)/(:segment)', 'producto_Controller::estado_producto/$1/$2');
 $routes->get('/crea_producto', 'producto_Controller::index',['filter' => 'admin']);
 $routes->get('/agregar', 'producto_Controller::index',['filter' => 'admin'] );
 $routes->get('/produ-form', 'producto_Controller::creaproducto',['filter' => 'admin']);
// $routes->post('/enviar-prod', 'producto_Controller::store', ['filter' => 'admin']);
 $routes->post('/store', 'producto_Controller::store', ['filter' => 'admin']);
 $routes->get('editar/(:num)', 'producto_Controller::vistaEditarProducto/$1',['filter' => 'admin']);
 $routes->post('modifica/(:num)', 'producto_Controller::editar_producto/$1',['filter' => 'admin']);
 $routes->get('activar_pro/(:num)', 'producto_Controller::activarproducto/$1',['filter' => 'admin']);


/**
 * Rutas Categoria
 */
 $routes->get('/categoria', 'categoria_Controller::index');
 $routes->get('/filtrar', 'categoria_Controller::filtrar');
 $routes->get('/crud_categoria', 'categoria_Controller::crud_categoria', ['filter' => 'admin']);
 $routes->get('/categoria-form', 'categoria_Controller::crea_categoria', ['filter' => 'admin']);
 $routes->post('/enviar-categoria', 'categoria_Controller::store', ['filter' => 'admin']);
$routes->get('estado_Categoria/(:num)/(:segment)', 'Categoria_controller::estado_categoria/$1/$2', ['filter' => 'admin'] );
$routes->post('guardarCategoria', 'Categoria_controller::guardar');
$routes->post('actualizarCategoria', 'Categoria_controller::actualizar');
/**
 * Rutas Carrito
 */
$routes->get('/todos_p', 'Carrito_controller::catalogo',['filter' => 'auth']);
$routes->get('/muestro', 'Carrito_controller::muestra',['filter' => 'auth']);
$routes->post('/carrito_actualiza','Carrito_controller::actualiza_carrito',['filter' => 'auth']);
$routes->post('/carrito_agrega', 'Carrito_controller::add',['filter' => 'auth']); 
$routes->get('carrito_elimina/(:any)','Carrito_controller::remove/$1',['filter' => 'auth']);
$routes->get('/borrar','Carrito_controller::borrar_carrito',['filter' => 'auth']);
$routes->post('/carrito_comprar', 'ventas_Controller::registrar_venta',['filter' => 'auth']);

/**
 * Rutas ventas
 */

//$routes->get('/vista_compras', 'Ventascontroller::ver_facturas_usuario',['filter' => 'auth']);
$routes->get('/muestra_ventas', 'ventas_Controller::ver_ventas', ['filter' => 'admin']);
$routes->get('detalle_venta/(:num)', 'ventas_Controller::ver_venta_detalle/$1', ['filter' => 'admin']);



/**
 * Rutas consultas 
 */

$routes->post('/enviar_consulta', 'consulta_Controller::enviar', ['filter' => 'auth']);
$routes->get('/listar_consultas', 'consulta_Controller::index', ['filter' => 'admin'] );
$routes->get('/ver_detalle/(:num)', 'consulta_Controller::verConsulta/$1',  ['filter' => 'admin']);
$routes->post('/enviar_consulta_cont', 'consulta_Controller::enviar_contacto');
$routes->get('/consulta_view', 'consulta_Controller::consulta_usuario_logueado', ['filter' => 'auth'] );
$routes->get('estado_consulta/(:num)/(:segment)', 'consulta_Controller::cambiar_estado/$1/$2');



$routes->get('/crud_usuario', 'usuario_Controller::crud_usuario', ['filter' => 'auth'] );
$routes->get('borrarUsuario/(:num)', 'usuario_Controller::deleteproducto/$1', ['filter' => 'auth'] );
$routes->get('/eliminadoUsuario', 'usuario_Controller::eliminados', ['filter' => 'auth'] );
$routes->get('activar_user/(:num)', 'usuario_Controller::activar/$1', ['filter' => 'auth'] );
$routes->get('estadoUsuario/(:num)/(:segment)', 'usuario_Controller::cambiar_estado/$1/$2');
/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
