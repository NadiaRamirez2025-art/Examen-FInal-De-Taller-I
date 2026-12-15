<?php
namespace App\Controllers;
Use App\Models\producto_Model;
Use App\Models\categoria_Model;
use CodeIgniter\Controller;

class producto_Controller extends Controller
{
    public function __construct(){
        helper(['url', 'form']);
        $this->session = \Config\Services::session();
    }
/*
    public function index()
    {
        $productoModel = new producto_Model();
        $data['producto'] = $productoModel->orderBy('id_producto', 'DESC')->findAll();

        $categoriamodel = new categoria_Model();
        $data['categorias'] = $categoriamodel->getCategorias();
        
        $data['titulo']= 'Crud_productos';
        echo view('front/head', $data);
        echo view('front/navbar_view');
        echo view('back/productos_view', $data);
        echo view('front/footer');
    }*/

    public function index()
{
    $nombre       = trim($this->request->getGet('nombre') ?? '');
    $categoria_id = $this->request->getGet('categoria_id');

    $productoModel = new producto_Model();

    if ($nombre !== '') {
        $productoModel->like('nombre_prod', $nombre);
    }
    if (!empty($categoria_id)) {
        $productoModel->where('categoria_id', $categoria_id);
    }

    $data['producto']  = $productoModel->orderBy('id_producto', 'DESC')->paginate(10);
    $data['pager']     = $productoModel->pager;
    $data['categorias'] = (new categoria_Model())->getCategorias();
    $data['filtros']   = ['nombre' => $nombre, 'categoria_id' => $categoria_id];

    $data['titulo'] = 'Crud_productos';
    echo view('front/head', $data);
    echo view('front/navbar_view');
    echo view('back/productos_view', $data);
    echo view('front/footer');
}

//se añadio
    public function activarproducto($id = null) {
        $producto = new producto_Model();
        $data = ['eliminado' => "NO" ];
        
        $producto->update($id, $data);

        $this->session->setFlashdata('mensaje', 'Producto activado correctamente');

        return $this->response->redirect(site_url('/productos_view'));
    }

public function vistaEditarProducto($id = null) {
    $productoModel = new producto_Model();
    $categoriaModel = new categoria_Model();
    
    // Unificamos todo en el arreglo $data
    $data['titulo'] = 'Editar producto';
    
    $data['categorias'] = $categoriaModel->orderBy('id_categoria', 'DESC')->findAll();
    $data['old'] = $productoModel->where('id_producto', $id)->first();
    $data['categoria_producto'] = $categoriaModel->where('id_categoria', $data['old']['categoria_id'])->first();

    echo view('front/head', $data);     
    echo view('front/navbar_view', $data); 
    echo view('back/editar_producto_view', $data);
    echo view('front/footer');
}

    public function estado_producto($id = null, $nuevo_estado = null) {
    $producto = new producto_Model();
    $data = ['eliminado' => $nuevo_estado];

    $producto->update($id, $data);

    $mensaje = ($nuevo_estado == 'SI') ? 'Producto eliminado' : 'Producto restaurado';
    session()->setFlashdata('mensaje', $mensaje . ' correctamente');

    return redirect()->to(base_url('crea_producto')); 
}

  public function editar_producto($id = null) {
    helper(['url', 'form', 'html']);

   $rules = [
    'nombre-prod' => [
        'label'  => 'La descripción',
        'rules'  => 'required|min_length[2]',
        'errors' => [
            'required'   => 'La descripción no puede estar vacía.',
            'min_length' => 'La descripción debe tener al menos 2 caracteres.',
        ],
    ],
    'precio' => [
        'label'  => 'El precio de costo',
        'rules'  => 'required|numeric|greater_than[0]',
        'errors' => [
            'required'     => 'El precio de costo no puede estar vacío.',
            'numeric'      => 'El precio de costo debe ser un número.',
            'greater_than' => 'El precio de costo debe ser mayor que 0.',
        ],
    ],
    'precio-venta' => [
        'label'  => 'El precio de venta',
        'rules'  => 'required|numeric|greater_than[0]',
        'errors' => [
            'required'     => 'El precio de venta no puede estar vacío.',
            'numeric'      => 'El precio de venta debe ser un número.',
            'greater_than' => 'El precio de venta debe ser mayor que 0.',
        ],
    ],
    'stock' => [
        'rules'  => 'required|integer|greater_than_equal_to[0]',
        'errors' => [
            'required'              => 'El stock no puede estar vacío.',
            'integer'               => 'El stock debe ser un número entero.',
            'greater_than_equal_to' => 'El stock no puede ser negativo.',
        ],
    ],
    'stock-min' => [
        'label'  => 'El stock mínimo',
        'rules'  => 'required|integer|greater_than[0]',
        'errors' => [
            'required'     => 'El stock mínimo no puede estar vacío.',
            'integer'      => 'El stock mínimo debe ser un número entero.',
            'greater_than' => 'El stock mínimo debe ser mayor que 0.',
        ],
    ],
];

    $producto = new producto_Model();

    if ($this->validate($rules)) {
        $data = [
            'nombre_prod' => $this->request->getVar('nombre-prod'),
            'categoria_id' => $this->request->getVar('cod_categoria'),
            'precio' => $this->request->getVar('precio'),
            'precio_vta' => $this->request->getVar('precio-venta'),
            'stock' => $this->request->getVar('stock'),
            'stock_min' => $this->request->getVar('stock-min'),
        ];

        if ($this->request->getFile('imagen')->isValid()) {
            $img = $this->request->getFile('imagen');
            $nombre_aleatorio = $img->getRandomName();
            $img->move(FCPATH . 'assets/img', $nombre_aleatorio); 
            $data['imagen'] = $img->getName();
        }

        $producto->update($id, $data);
        $this->session->setFlashdata('mensaje', 'Producto editado correctamente');
        return $this->response->redirect(site_url('crea_producto'));
    } else {
        $data['old'] = $producto->where('id_producto', $id)->first();
        $categoriaModel = new categoria_Model();
        $data['validation'] = $this->validator;
        $data['categorias'] = $categoriaModel->orderBy('id_categoria', 'DESC')->findAll();
        $data['categoria_producto'] = $categoriaModel->where('id_categoria', $data['old']['categoria_id'])->first();
        

     $data['titulo']= 'Productos';
            echo view('front/head', $data); 
            echo view('front/navbar_view', $data); 
            echo view('back/editar_producto_view', $data);
            echo view('front/footer');
        
    }
}

    public function store() {
    $categoriamodel = new categoria_Model();
    $data['categorias'] = $categoriamodel->getCategorias();
    
    $rules = [
        'nombre_prod' => [
            'rules'  => 'required|min_length[2]',
            'errors' => [
                'required' => 'Debes proporcionar un {field}.',
                'min_length' => 'El {field} debe tener al menos {param} caracteres.'
            ],
        ],
        'categoria' => [
            'rules'  => 'required|is_not_unique[categorias.id_categoria]',
            'errors' => [
                'required' => 'Debes seleccionar una {field} válida.',
                'is_not_unique' => 'La {field} seleccionada no es válida.'
            ],
        ],
        'precio' => [
            'rules'  => 'required|greater_than[0]',
            'errors' => [
                'required' => 'Debes especificar un {field}',
                'greater_than' => 'El valor de {field} debe ser mayor que 0.'
            ],
        ],
        'precio_vta' => [
            'rules'  => 'required|greater_than[0]',
            'errors' => [
                'required' => 'Debes especificar un {field}',
                'greater_than' => 'El valor de {field} debe ser mayor que 0.'
            ],
        ],
        'stock' => [
            'rules'  => 'required|greater_than_equal_to[0]',
            'errors' => [
                'required'              => 'Debes colocar el stock.',
                'greater_than_equal_to' => 'El stock no puede ser negativo.'
            ],
        ],
        'stock-min' => [
            'rules'  => 'required|greater_than_equal_to[0]',
            'errors' => [
                'required'              => 'Debes colocar el stock mínimo.',
                'greater_than_equal_to' => 'El stock mínimo no puede ser negativo.'
            ],
        ],
       
    ];


    if (!$this->validate($rules)) {
    return redirect()->back()->withInput()->with('validation', $this->validator);
    } else {
       
        $img = $this->request->getFile('imagen');
        $nombre_aleatorio = $img->getRandomName();
        $img->move(FCPATH . 'assets/img', $nombre_aleatorio);

   
        $data = [
            'nombre_prod' => $this->request->getVar('nombre_prod'),
            'imagen' => $nombre_aleatorio, 
            'categoria_id' => $this->request->getVar('categoria'),
            'precio' => $this->request->getVar('precio'),
            'precio_vta'   => $this->request->getVar('precio_vta'),
            'stock' => $this->request->getVar('stock'),
            'stock_min' => $this->request->getVar('stock_min'),
        ];

      
        $producto = new producto_Model();
        $producto->insert($data);

        return redirect()->to(site_url('crea_producto'))->with('mensaje', 'Producto guardado con éxito');
    }
}

}


