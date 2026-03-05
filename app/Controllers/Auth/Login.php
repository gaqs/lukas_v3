<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserProfileModel;
use App\Models\UserEmailVerificationModel;

use Config\Services;

class Login extends BaseController
{
    protected $userProfileModel;
    protected $userEmailVerificationModel;
    protected $validation;

    public function __construct()
    {
        $this->validation = Services::validation();
        $this->userProfileModel = new UserProfileModel();
        $this->userEmailVerificationModel = new UserEmailVerificationModel();
    }

    public function index()
    {
        return view('auth/login');
    }

    public function authenticate()
    {
        $request = $this->request->getPost();

        if( !$this->validation->run($request, 'login_rules') ){
            return redirect()->back()->withInput()->with('errors', $this->validation->getErrors());
        }
        //verificar user(rut) y pass
        $user = $this->userProfileModel->where('rut', $request['rut'])
                                       ->asObject()
                                       ->first();
        //verificar contraseña
        if($user && password_verify($request['password'], $user->password)){
            //busca el correo asociado al usuario en tabla verificacion
            $verified_email = $this->userEmailVerificationModel->select('email')
                                                      ->where('id', $user->user_email_id)
                                                      ->asObject()
                                                      ->first();
            //guardar en session el id de verificación de correo y el correo verificado
            $data = [
                'email' => $verified_email->email,
                'id' => $user->id,
                'name' => $user->name,
                'lastname' => $user->lastname,
                'rut' => $user->rut,
                'role' => $user->role,
                'loggedIn' => true
            ];
            session()->set($data);
            
            return redirect()->to(base_url('profile'))->with('success', 'Inicio de sesión exitoso. Bienvenido a tu perfil.');
        } else {
            return redirect()->back()->withInput()->with('error', 'RUT o contraseña incorrectos. Por favor intente nuevamente.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url())->with('success', 'Has cerrado sesión exitosamente.');
    }
    
}
