<?php
namespace App\Filters;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\UserEmailVerificationModel;

class EmailVerified implements FilterInterface
{

  public function before(RequestInterface $request, $arguments = null){
    //verificar si el usuario tiene el email verificado desde request
    $session = session();
    $verifiedId = $session->get('verified_email_id');

    if(empty($verifiedId)){
      //si no tiene el email verificado, redirigir a la página de verificación de email
      return redirect()->to('/auth/email_validation')->with('error', 'Debes verificar tu email para acceder a esta página.');
    }

    $model = new UserEmailVerificationModel();
    $verification = $model->asObject()->find($verifiedId);

    if($verification->verified == 0){
      //si el email no está verificado, redirigir a la página de verificación de email
      return redirect()->to('/auth/email_validation')->with('error', 'Debes verificar tu email para acceder a esta página.');
    }
  }

  public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
  {
      // No se necesita nada aquí
  }

}

?>