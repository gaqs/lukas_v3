<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class NoAuth implements FilterInterface
{
  public function before(RequestInterface $request, $arguments = null)
  {
    //filtro para evitar que trate de entrar sin sesion iniciada
    $session = session();
    if( $session->get('loggedIn')){

      $map = [
        'admin' => 'admin',
        'user' => 'profile'
      ];

      $role = $session->get('role');

      return redirect()->to( base_url($map[$role] ?? '/') );

    }
  }

  public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
  {
    //
  }
}
