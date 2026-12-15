<?php

namespace App\Controllers;

use App\Models\consultas_Model;
use App\Models\usuario_Model;
use CodeIgniter\Controller;

class consulta_Controller extends Controller
{
    public function __construct()
    {
        helper(['url', 'form']);
    }
/*
    public function index()
    {
        $v_consulta_model = new consultas_Model();
        $data['consultas'] = $v_consulta_model->orderBy('id_mensaje')->findAll();

        $usuarios = new usuario_Model();
        $data['usuario'] = $usuarios->getUsuariosActivos();

        $dato['titulo'] = 'Consultas';
        echo view('front/head', $data); 
        echo view('front/navbar_view', $data); 
        echo view('back/consultas_de_usuarios', $data);
        echo view('front/footer', $data); 
    }*/

 public function index()
{
    $desde      = $this->request->getGet('desde');
    $hasta      = $this->request->getGet('hasta');
    $texto      = trim($this->request->getGet('q') ?? '');
    $respondido = $this->request->getGet('respondido');
    $motivo     = trim($this->request->getGet('motivo') ?? '');

    // Si las fechas están al revés, se intercambian
    if ($desde && $hasta && $desde > $hasta) {
        [$desde, $hasta] = [$hasta, $desde];
    }

    $model = new consultas_Model();

    if (!empty($desde)) {
        $model->where('DATE(fecha_envio) >=', $desde);
    }
    if (!empty($hasta)) {
        $model->where('DATE(fecha_envio) <=', $hasta);
    }
    if ($texto !== '') {
        $model->groupStart()
                ->like('nombre_emisor', $texto)
                ->orLike('email', $texto)
                ->orLike('usuario', $texto)
              ->groupEnd();
    }
    if ($respondido === 'SI' || $respondido === 'NO') {
        $model->where('respondido', $respondido);
    }
    if ($motivo !== '') {
        $model->like('motivo', $motivo);
    }

    $data['consultas'] = $model->orderBy('fecha_envio', 'DESC')->findAll();
    $data['filtros']   = [
        'desde'      => $desde,
        'hasta'      => $hasta,
        'q'          => $texto,
        'respondido' => $respondido,
        'motivo'     => $motivo,
    ];

    $usuarios = new usuario_Model();
    $data['usuario'] = $usuarios->getUsuariosActivos();

    $data['titulo'] = 'Consultas';
    echo view('front/head', $data);
    echo view('front/navbar_view', $data);
    echo view('back/consultas_de_usuarios', $data);
    echo view('front/footer', $data);
}

    
    public function consulta_usuario_logueado()
    {
        $v_consulta_model = new consultas_Model();
        $data['consultas'] = $v_consulta_model->orderBy('id_mensaje')->findAll();

        $usuarios = new usuario_Model();
        $data['usuario'] = $usuarios->getUsuariosActivos();

        $dato['titulo'] = 'Consultas';
        echo view('front/head', $data); 
        echo view('front/navbar_view', $data); 
        echo view('back/consulta_view', $data);
        echo view('front/footer', $data); 
    }

    public function formValidation() {       
        $input = $this->validate([
            'nombre_emisor' => 'required|min_length[3]',
            'apellido' => 'required|min_length[3]|max_length[25]',
            'email' => 'required|min_length[4]|max_length[100]|valid_email',
            'mensaje' => 'required|min_length[3]|max_length[256]',
        ]);
        
        $formModel = new consultas_Model();
    
        if (!$input) {
            $data['titulo'] = 'Error en consulta'; 
            echo view('front/head', $data);
            echo view('front/navbar_view');
            echo view('front/contacto', ['validation' => $this->validator]);
            echo view('front/footer');
        } else {
            $formModel->save([
                'nombre_emisor' => $this->request->getVar('nombre_emisor'),
                'apellido' => $this->request->getVar('apellido'),
                'email' => $this->request->getVar('email'),
                'mensaje' => $this->request->getVar('mensaje'),
                'respondido' => 'NO',
            ]);
    
            session()->setFlashdata('success', 'Gracias por la consulta');
            return redirect()->to(base_url('/contacto'));
        }
    }

    public function enviar()
        {
            helper(['form', 'url']); 

            $session = session();
            $usuario = $session->get('usuario');
            $id_usuario = $session->get('id_usuario');
            $nombre = $session->get('nombre');
            $email = $session->get('email');
            

            if (!$id_usuario) {
              
                return redirect()->to(base_url('/login'))->with('error', 'Usuario no logueado');
            }
        
            $fecha_envio = date('Y-m-d H:i:s'); 
            $mensaje = $this->request->getPost('mensaje'); 
            $motivo = $this->request->getPost('motivo');
            
            $modelConsultas = new consultas_Model();

            $datos_consulta = [
             
                'usuario' => $usuario,
                'nombre_emisor' => $nombre,
                'email' => $email,
                'fecha_envio' => $fecha_envio,
                'mensaje' => $mensaje,
                'motivo' => $motivo,
                'respondido' => 'NO',
                
            ];

            $insert_id = $modelConsultas->insert($datos_consulta);

            if ($insert_id) {
                return redirect()->to(site_url('consulta_view'))->with('success', 'Consulta enviada correctamente');
            } else {
                echo view('front/head', ['titulo' => 'Error al enviar la consulta']);
                echo view('back/consulta_view', ['error' => 'Hubo un problema al enviar la consulta. Por favor, intenta nuevamente.']);
            }
        }

public function enviar_contacto()
{
            $id_usuario =  $this->request->getPost('id_usuario');
            $nombre = $this->request->getPost('nombre_emisor');
            $email = $this->request->getPost('email');
            $fecha_envio = date('Y-m-d H:i:s'); 
            $mensaje = $this->request->getPost('mensaje'); 
            $motivo = $this->request->getPost('motivo');
            $modelConsultas = new consultas_Model();

            $datos_consulta = [
                'id_usuario' => $id_usuario,
                'nombre_emisor' => $nombre,
                'email' => $email,
                'fecha_envio' => $fecha_envio,
                'mensaje' => $mensaje,
                'motivo' => $motivo,
                'respondido' => 'NO',                
            ];

         
            $insert_id = $modelConsultas->insert($datos_consulta);

            if ($insert_id) {

                $mensaje = 'Consulta enviada correctamente. Gracias por contactarnos.';

                echo view('front/head', ['titulo' => 'Consulta']);
                echo view('front/navbar_view');
                echo view('front/contacto',  ['mensaje' => $mensaje]);
                echo view('front/footer');
            } else {
                echo view('front/head', ['titulo' => 'Error al enviar la consulta']);
                echo view('back/consulta_view', ['error' => 'Hubo un problema al enviar la consulta. Por favor, intenta nuevamente.']);
            }
}

    public function cambiar_estado($id = null, $nuevo_estado = null) {
    $modelo = new consultas_Model(); 
    
    $data = [
        'respondido' => $nuevo_estado
    ];

    $modelo->update($id, $data);
    $mensaje = ($nuevo_estado == 'SI') ? 'Consulta  respondida' : 'Consulta  pendiente';
    return redirect()->back()->with('success', $mensaje);
}
}
