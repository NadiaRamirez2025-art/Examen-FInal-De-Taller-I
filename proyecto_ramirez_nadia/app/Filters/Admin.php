<?php namespace App\Filters;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class Admin implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {  

        $session = \Config\Services::session();
       
        if(!$session->get('logged_in')) {
            //entonces redirectiona la pagina de iniciar sesión
            $session->setFlashdata('success', 'Debes iniciar sesión.');
            return redirect()->to('login');
        }
        if ($_SESSION['perfil_id'] != "1") {
            $session->setFlashdata('successA', 'No tienes los permisos de Administrador.');
            return redirect()->to('');
        }
    }
    //-----------------------------------------
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //Hacer algo
    }
}
    
