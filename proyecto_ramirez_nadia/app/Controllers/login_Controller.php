<?php 
namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\usuario_Model;
  
class login_Controller extends BaseController
{
    public function login()
    {
        helper(['form','url']);
      
        $dato['titulo']='login'; 
        echo view('front/head',$dato);
        echo view('front/navbar_view');
        echo view('back/login');
        echo view('front/footer');
    } 
  
    /**public function auth()
    {
        $session = session(); 
        $model = new usuario_Model();

        //traemos los datos del formulario
        $user = $this->request->getVar('usuario');
        $password = $this->request->getVar('pass');
        
        $data = $model->where('usuario', $user)->first(); //consulta sql 
        if($data){
            $pass = $data['pass'];
               $ba= $data['baja'];
                if ($ba == 'SI'){
                     $session->setFlashdata('msg', 'usuario dado de baja');
                     return redirect()->to('/login');
                 }
                    //Se verifican los datos ingresados para iniciar, si cumple la verificaciòn inicia la sesion
               $verify_pass = password_verify($password, $pass);
               
                   //password_verify determina los requisitos de configuracion de la contraseña
                   if($verify_pass){
                     $ses_data = [
                    'id_usuario' => $data['id_usuario'],
                    'nombre' => $data['nombre'],
                    'apellido'=> $data['apellido'],
                    'email' =>  $data['email'],
                    'usuario' => $data['usuario'],
                    'perfil_id'=> $data['perfil_id'],
                    'logged_in'  => TRUE
                ];
                  //Si se cumple la verificacion inicia la sesiòn  
                  $session->set($ses_data);

                    session()->setFlashdata('success', 'Bienvenido!!');

                    if ($data['perfil_id'] == 1) {
                        return redirect()->to('/panel_admin');
                    } else {
                        return redirect()->to('/');
                    }
                  // return redirect()->to('/prueba');//pagina principal
            }else{  
                 //no paso la validaciòn de la password
               $session->setFlashdata('msg', 'Password Incorrecta');
                return redirect()->to('/login');
         }   
        }else{
             //no paso la validaciòn del correo
            $session->setFlashdata('msg', 'No Existe el Email o es Incorrecto');
            return redirect()->to('/login');
      } 
    
  } */   

  public function auth()
{
    $session = session();

    $rules = [
        'usuario' => [
            'rules'  => 'required',
            'errors' => ['required' => 'Debés ingresar tu usuario.'],
        ],
        'pass' => [
            'rules'  => 'required',
            'errors' => ['required' => 'Debés ingresar tu contraseña.'],
        ],
    ];

    if (!$this->validate($rules)) {
        return redirect()->to(base_url('login'))
                         ->withInput()
                         ->with('errores', $this->validator->getErrors());
    }

    $model    = new usuario_Model();
    $user     = trim($this->request->getPost('usuario'));
    $password = $this->request->getPost('pass');

    $data = $model->where('usuario', $user)->first();

    // 2. Usuario inexistente o contraseña incorrecta
  
    if (!$data || !password_verify($password, $data['pass'])) {
        return redirect()->to(base_url('login'))
                         ->withInput()
                         ->with('msg', 'Usuario o contraseña incorrectos.');
    }

    if ($data['baja'] == 'SI') {
        return redirect()->to(base_url('login'))
                         ->withInput()
                         ->with('msg', 'Tu cuenta fue dada de baja. Contactá al administrador.');
    }
    $session->set([
        'id_usuario' => $data['id_usuario'],
        'nombre'     => $data['nombre'],
        'apellido'   => $data['apellido'],
        'email'      => $data['email'],
        'usuario'    => $data['usuario'],
        'perfil_id'  => $data['perfil_id'],
        'logged_in'  => true,
    ]);

    $session->setFlashdata('success', '¡Bienvenido!');

    return redirect()->to($data['perfil_id'] == 1 ? '/panel_admin' : '/');
}

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/');
    }
} 
