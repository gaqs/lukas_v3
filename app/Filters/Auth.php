<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class Auth implements FilterInterface
{
  public function before(RequestInterface $request, $arguments = null)
  {
    //filtro para evitar que trate de entrar sin sesion iniciada
    if(!session()->get('loggedIn')){
      session()->setFlashdata('failure','Necesita iniciar sesión con su cuenta para poder acceder a esta sección.');
      return redirect()->to( base_url('auth/login') );
    }

    //filtro para evitar que trate de entrar a secciones sin tener el rol adecuado
    if( !in_array(session()->get('role'), $arguments) ){
      session()->setFlashdata('failure','No tiene permisos suficientes para poder ingresar a esta sección.');
      return redirect()->to( base_url() );
    }

  }


  public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
  {
    //
  }
}
