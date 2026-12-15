<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
    $data= ['titulo' => 'Principal'];
        return view ('front/head',$data)
         . view('front/navbar_view',$data) 
         . view('front/principal',$data)
         . view('front/footer',$data);
    }

    public function quienesSomos()
    {
     $data= ['titulo' => 'Quienes somos'];
            return view ('front/head',$data)
            . view('front/navbar_view',$data)
            . view('front/quienesSomos',$data)
            . view('front/footer',$data);
    }

    public function terminosyUsos()
    {
        $data= ['titulo' => 'Terminos y Usos'];
        return view('front/head',$data) 
        . view('front/navbar_view',$data)
        . view('front/terminosyUsos',$data)
        . view('front/footer',$data);
    }

    public function contacto()
    {
        $data= ['titulo' => 'Información de Contactos'];
        return view('front/head',$data)
        . view('front/navbar_view',$data)
        . view ('front/contacto',$data)
        . view('front/footer',$data);
    }

    public function comercializacion()
    { 
        $data= ['titulo' => 'Comercializacion'];
        return view('front/head',$data) 
        . view('front/navbar_view',$data)
        . view ('front/comercializacion',$data)
        . view('front/footer',$data);
    }

}
?>