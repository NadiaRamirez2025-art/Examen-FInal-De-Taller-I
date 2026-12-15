<?php
namespace App\Controllers;
Use App\Models\usuario_Model;
use CodeIgniter\Controller;

class usuario_Controller extends Controller{

    public function __construct(){
           helper(['form', 'url']);

    }
    public function create() {
        
         $dato['titulo']='Registro'; 
         echo view('front/head',$dato);
         echo view('front/navbar_view');
         echo view('back/registro');
         echo view('front/footer');
      }
 
    public function formValidation() {
             
        $input = $this->validate([
            'nombre'   => 'required|min_length[3]',
            'apellido' => 'required|min_length[3]|max_length[25]',
            'email'    => 'required|min_length[4]|max_length[100]|valid_email|is_unique[usuarios.email]',
             'usuario'  => 'required|min_length[3]|is_unique[usuarios.usuario]',
            'pass'     => 'required|min_length[3]|max_length[10]',
        ],
        [ //Errors
          'nombre'=> [
              'required'=>'El nombre es obligatorio.',
              'min_length' => 'El nombre debe tener al menos 3 caracteres.',
          
          ],
          'apellido'=> [
              'required'=>'El apellido es obligatorio.',
              'min_length' => 'El apellido debe tener al menos 3 caracteres.',
              'max_length' => 'El apellido no puede superar los 25 caracteres.',
          ],
          'email'=> [
              'required'=>'El email es obligatorio.',
              'min_length' => 'El correo electrónico debe tener al menos 4 caracteres.',
              'max_length' => 'El correo electrónico no puede superar los 100 caracteres.',
              'valid_email' => 'El correo electrónico no es válido.',
              'is_unique' => 'Este correo electrónico ya está registrado.',
          ],
          'usuario'=> [
              'required'=>'El usuario es obligatorio.',
              'min_length' => 'El usuario debe tener al menos 3 caracteres.',
              'is_unique' => 'Este usuario ya está en uso.',
          ],
          'pass' => [
              'required'=>'La contraseña es obligatorio.',
              'min_length' => 'La contraseña debe tener al menos 3 caracteres.',
              'max_length' => 'La contraseña no puede superar los 10 caracteres.',
              
          ],]);
        $formModel = new usuario_Model();
     
        if (!$input) {
               $data['titulo']='Registro'; 
                echo view('front/head',$data);
                echo view('front/navbar_view');
                echo view('back/registro', ['validation' => $this->validator]);
                echo view('front/footer');

        } else {
            $formModel->save([
                'nombre' => $this->request->getVar('nombre'),
                'apellido'=> $this->request->getVar('apellido'),
                'email'=> $this->request->getVar('email'),
                'usuario'=> $this->request->getVar('usuario'),
                'pass' => password_hash($this->request->getVar('pass'), PASSWORD_DEFAULT),
                'perfil_id' => 2,
              //password_hash() crea un nuevo hash de contraseña usando un algoritmo de hash de único sentido.
            ]);  
             
            // Flashdata funciona solo en redirigir la función en el controlador en la vista de carga.
               session()->setFlashdata('success', 'Usuario registrado con exito');
               
                return redirect()->to('/registro');
      
        }

    }
 
/*
    public function crud_usuario(){
      $usuarios = new usuario_Model();
      $data['usuario'] = $usuarios->findAll();

      $dato['titulo']='Registro'; 
      echo view('front/head', $dato);
      echo view('front/navbar_view');
      echo view('back/crud_usuario_view', $data);
      echo view('front/footer');
    }
*/

public function crud_usuario(){
    $texto  = trim($this->request->getGet('q') ?? '');
    $perfil = $this->request->getGet('perfil_id');
    $baja   = $this->request->getGet('baja');

    $usuarios = new usuario_Model();

    if ($texto !== '') {
        $usuarios->groupStart()
            ->like('nombre', $texto)
            ->orLike('apellido', $texto)
            ->orLike('usuario', $texto)
            ->orLike('email', $texto)
        ->groupEnd();
    }
    if (!empty($perfil)) { $usuarios->where('perfil_id', $perfil); }
    if ($baja === 'SI' || $baja === 'NO') { $usuarios->where('baja', $baja); }

    $data['usuario']  = $usuarios->findAll();
    $data['filtros']  = ['q' => $texto, 'perfil_id' => $perfil, 'baja' => $baja];

    $dato['titulo'] = 'Usuarios';
    echo view('front/head', $dato);
    echo view('front/navbar_view');
    echo view('back/crud_usuario_view', $data);
    echo view('front/footer');
}
  public function cambiar_estado($id = null, $nuevo_estado = null) {
    $usuarios = new usuario_Model();
    
    $data = ['baja' => $nuevo_estado];

    $usuarios->update($id, $data);

    $mensaje = ($nuevo_estado == 'SI') ? 'Usuario dado de baja con éxito!' : 'Usuario dado de alta con éxito!';
    session()->setFlashdata('mensaje', $mensaje);

    return $this->response->redirect(site_url('crud_usuario'));
}


    public function activar($id = null)
    {
        $userModel = new usuario_Model();
        $data['baja'] = $userModel->where('id_usuario', $id)->first();
        $data['baja'] = 'NO';

        session()->setFlashdata('mensaje', 'Usuario dado de alta con exito!');

         $userModel->update($id, $data);
        return $this->response->redirect(site_url('crud_usuario'));
    } 
    

        public function panel_admin()
        {
            // Comprobar que sea administrador
            if (session()->get('perfil_id') != 1) {
                return redirect()->to('/');
            }

            $dato['titulo'] = 'Panel de control Administrador';

            echo view('back/panel_admin_view', $dato);
        }


        public function perfil()
{
    $model = new usuario_Model();
    $data['usuario_actual'] = $model->find(session()->get('id_usuario'));
    $data['errores']        = session()->getFlashdata('errores') ?? [];
    $data['titulo']         = 'Mi perfil';

    echo view('front/head', $data);
    echo view('front/navbar_view');
    echo view('back/perfil_usuario', $data);
    echo view('front/footer');
}

public function actualizar_usuario()
{
    $id = (int) session()->get('id_usuario');

    $rules = [
        'usuario' => [
            'rules'  => "required|min_length[3]|max_length[30]|is_unique[usuarios.usuario,id_usuario,$id]",
            'errors' => [
                'required'   => 'El nombre de usuario no puede estar vacío.',
                'min_length' => 'El usuario debe tener al menos 3 caracteres.',
                'max_length' => 'El usuario no puede superar los 30 caracteres.',
                'is_unique'  => 'Ese nombre de usuario ya está en uso.',
            ],
        ],
    ];

    if (!$this->validate($rules)) {
        return redirect()->to(base_url('mi_perfil'))
                         ->withInput()
                         ->with('errores', $this->validator->getErrors());
    }

    $nuevo = trim($this->request->getPost('usuario'));

    $model = new usuario_Model();
    $model->update($id, ['usuario' => $nuevo]);

    // Actualiza la sesión para que el cambio se vea al instante
    session()->set('usuario', $nuevo);

    return redirect()->to(base_url('mi_perfil'))
                     ->with('success', 'Nombre de usuario actualizado correctamente.');
}

public function cambiar_password()
{
    $id = session()->get('id_usuario');

    $rules = [
        'pass_actual' => [
            'rules'  => 'required',
            'errors' => ['required' => 'Ingresá tu contraseña actual.'],
        ],
        'pass_nueva' => [
            'rules'  => 'required|min_length[6]|max_length[72]',
            'errors' => [
                'required'   => 'Ingresá la nueva contraseña.',
                'min_length' => 'La nueva contraseña debe tener al menos 6 caracteres.',
                'max_length' => 'La nueva contraseña no puede superar los 72 caracteres.',
            ],
        ],
        'pass_confirmar' => [
            'rules'  => 'required|matches[pass_nueva]',
            'errors' => [
                'required' => 'Repetí la nueva contraseña.',
                'matches'  => 'Las contraseñas no coinciden.',
            ],
        ],
    ];

    if (!$this->validate($rules)) {
        return redirect()->to(base_url('mi_perfil'))
                         ->with('errores', $this->validator->getErrors());
    }

    $model = new usuario_Model();
    $user  = $model->find($id);

    if (!password_verify($this->request->getPost('pass_actual'), $user['pass'])) {
        return redirect()->to(base_url('mi_perfil'))
                         ->with('errores', ['pass_actual' => 'La contraseña actual es incorrecta.']);
    }

    $model->update($id, [
        'pass' => password_hash($this->request->getPost('pass_nueva'), PASSWORD_DEFAULT),
    ]);

    return redirect()->to(base_url('mi_perfil'))
                     ->with('success', 'Contraseña actualizada correctamente.');
}
   
}
