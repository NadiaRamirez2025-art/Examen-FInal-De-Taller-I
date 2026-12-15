<?php
namespace App\Controllers;

use App\Models\producto_Model;
use App\Models\categoria_Model;
use CodeIgniter\Controller;

class categoria_Controller extends Controller
{
    public function __construct()
    {
        helper(['url', 'form']);
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        $categoriaModel = new categoria_Model();
        $data['categorias'] = $categoriaModel->where('categoria_eliminada', 'NO')->findAll();

        $productoModel = new producto_Model();
        $data['productos'] = $productoModel->select('productos.*')
            ->join('categorias', 'categorias.id_categoria = productos.categoria_id')
            ->where('productos.eliminado', 'NO')
            ->where('categorias.categoria_eliminada', 'NO')
            ->orderBy('productos.id_producto', 'DESC')
            ->paginate(8);
        $data['pager'] = $productoModel->pager;

        $data['categoria_seleccionada'] = '';
        $data['titulo'] = 'Catálogo';

        echo view('front/head', $data);
        echo view('front/navbar_view', $data);
        echo view('back/catalogo', $data);
        echo view('front/footer', $data);
    }

    public function filtrar()
    {
        $categoria_id   = $this->request->getGet('categoria_id');
        $productoModel  = new producto_Model();
        $categoriaModel = new categoria_Model();

        $productoModel->select('productos.*')
            ->join('categorias', 'categorias.id_categoria = productos.categoria_id')
            ->where('productos.eliminado', 'NO')
            ->where('categorias.categoria_eliminada', 'NO');

        if (!empty($categoria_id)) {
            $productoModel->where('productos.categoria_id', $categoria_id);
        }

        $data['productos']              = $productoModel->orderBy('productos.id_producto', 'DESC')->paginate(8);
        $data['pager']                  = $productoModel->pager;
        $data['categorias']             = $categoriaModel->where('categoria_eliminada', 'NO')->findAll();
        $data['categoria_seleccionada'] = $categoria_id;
        $data['titulo']                 = 'Catálogo';

        echo view('front/head', $data);
        echo view('front/navbar_view');
        echo view('back/catalogo', $data);
        echo view('front/footer');
    }

    public function crud_categoria()
    {
        $texto  = trim($this->request->getGet('q') ?? '');
        $estado = $this->request->getGet('estado');   // NO = activas, SI = eliminadas

        $categoriaModel = new categoria_Model();

        if ($texto !== '') {
            $categoriaModel->like('descripcion', $texto);
        }
        if ($estado === 'SI' || $estado === 'NO') {
            $categoriaModel->where('categoria_eliminada', $estado);
        }

        $data['categorias'] = $categoriaModel->findAll();
        $data['filtros']    = ['q' => $texto, 'estado' => $estado];
        $data['titulo']     = 'Categorías';

        echo view('front/head', $data);
        echo view('front/navbar_view', $data);
        echo view('back/crud_categoria', $data);
        echo view('front/footer', $data);
    }

    public function estado_categoria($id = null, $nuevo_estado = null)
    {
        $catalogo = new categoria_Model();
        $catalogo->update($id, ['categoria_eliminada' => $nuevo_estado]);

        $mensaje = ($nuevo_estado == 'SI') ? 'Categoría borrada correctamente' : 'Categoría reestablecida con éxito';
        $this->session->setFlashdata('mensaje', $mensaje);

        return $this->response->redirect(site_url('/crud_categoria'));
    }

    public function store()
    {
        $input = $this->validate([
            'categoria' => [
                'label'  => 'Categoría',
                'rules'  => 'required|min_length[3]|is_unique[categorias.descripcion]',
                'errors' => [
                    'required'   => 'Debes proporcionar una descripción.',
                    'min_length' => 'La descripción debe tener al menos 3 caracteres.',
                    'is_unique'  => 'Esta categoría ya existe en la base de datos.'
                ]
            ]
        ]);

        if (!$input) {
            $data['titulo'] = 'Alta';
            echo view('front/head', $data);
            echo view('front/navbar_view');
            echo view('back/alta_categoria_view', ['validation' => $this->validator]);
            echo view('front/footer');
        } else {
            $categoriaModel = new categoria_Model();
            $categoriaModel->insert([
                'descripcion'         => $this->request->getVar('categoria'),
                'categoria_eliminada' => 'NO',
            ]);

            return redirect()->to(site_url('crud_categoria'));
        }
    }

    public function guardar()
    {
        $model = new categoria_Model();

        $model->insert([
            'descripcion'         => $this->request->getPost('descripcion'),
            'categoria_eliminada' => 'NO'
        ]);

        return redirect()->to(base_url('crud_categoria'))->with('mensaje', 'Categoría agregada con éxito');
    }

    public function actualizar()
    {
        $model = new categoria_Model();
        $id = $this->request->getPost('id_categoria');

        $model->update($id, ['descripcion' => $this->request->getPost('descripcion')]);

        return redirect()->to(base_url('crud_categoria'))->with('mensaje', 'Categoría actualizada con éxito');
    }
}