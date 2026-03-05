<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use App\Models\UserProfileModel;
use App\Models\UserEmailVerificationModel;
use CodeIgniter\I18n\Time;

class PasswordReset extends BaseController
{
    protected $validation;
    protected $userProfileModel;
    protected $userEmailVerificationModel;
    protected $cooldown_token; //el mismo que coldown_code del email verification

    public function __construct()
    {
        $this->validation = Services::validation();
        $this->userProfileModel = new UserProfileModel();
        $this->userEmailVerificationModel = new UserEmailVerificationModel();
        $this->cooldown_token = (int) env('code.expiretime', 3600); //tiempo en segundos, por defecto 1 hora
    }

    //vista para solicitar el reseteo de contraseña (ingresar email y rut)
    public function index()
    {
        return view('auth/password_forgot');
    }

    //envio de correo con token de reseteo
    public function send()
    {
        $request = $this->request->getPost();
        //validar request
        if( !$this->validation->run($request, 'password_reset_rules') ){
            return redirect()->back()->withInput()->with('errors', $this->validation->getErrors());
        }

        //verificar si el rut y correo estan asociados entre ambas tablas
        $user = $this->userProfileModel->select('user_profile.*, uev.email')
                                       ->join('user_email_verifications uev', 'uev.id = user_profile.user_email_id')
                                       ->where('user_profile.rut', $request['rut'])
                                       ->where('uev.email', $request['email'])
                                       ->asObject()
                                       ->first();

        if($user == null){
            return redirect()->back()->withInput()->with('error', 'No se encontró un usuario con el RUT y correo proporcionados');
        }

        //generar token y expiracion
        $token = bin2hex(openssl_random_pseudo_bytes(32)); //token de validacion por link
        $data = [
            'id' => $user->user_email_id,
            'email_verification_token' => $token,
            'expires_at' => Time::now()->addSeconds($this->cooldown_token)->toDateTimeString(), //expiracion del token
        ];

        $this->userEmailVerificationModel->save($data);
        //enviar correo con token (link)
        $data_email = [
            'email' => $request['email'],
            'link' => base_url('auth/password_reset/reset?token='.$token),
        ];

        $message = view('email/password_reset', $data_email);
        $send = sendEmail($request['email'], null, 'Olvidaste tu contraseña', $message, null);

        if($send){
            return redirect()->back()->with('success', 'Se ha enviado un correo con las instrucciones para restablecer su contraseña');
        }else{
            return redirect()->back()->with('error', 'Error al enviar el correo, por favor intente nuevamente');
        }

    }

    //verificacion de token y carga de vista de cambio de password
    public function reset()
    {
        $token = $this->request->getGet('token');
        //verificar token y expires_at
        $emailVerification = $this->userEmailVerificationModel->where('email_verification_token', $token)->asObject()->first();
        if( !$emailVerification || Time::now()->isAfter($emailVerification->expires_at) ){
            return redirect()->to(base_url('auth/password_reset'))->with('error', 'Token inválido o expirado');
        }

        return view('auth/password_reset', ['token' => $token]);
    }

    
    public function update()
    {
        $request = $this->request->getPost();
        //validar request
        if( !$this->validation->run($request, 'update_password_rules') ){
            return redirect()->back()->withInput()->with('errors', $this->validation->getErrors());
        }
        
        $token = $request['token'];
        //verificar token y expires_at
        $emailVerification = $this->userEmailVerificationModel->where('email_verification_token', $token)->asObject()->first();
        if( !$emailVerification || Time::now()->isAfter($emailVerification->expires_at) ){
            return redirect()->to(base_url('auth/password_reset'))->with('error', 'Token inválido o expirado');
        }

        //actualizar password del usuario asociado al email
        $user = $this->userProfileModel->where('user_email_id', $emailVerification->id)->asObject()->first();
        //password se hashea automaticamente desde model
        $user->password = $request['password'];
        $saved = $this->userProfileModel->save($user);

        if( !$saved ){
            return redirect()->back()->withInput()->with('error', 'Error al actualizar la contraseña, por favor intente nuevamente');
        }
        //invalidar token de reseteo
        $emailVerification->expires_at = Time::now()->toDateTimeString(); //expirar el token inmediatamente
        $this->userEmailVerificationModel->save($emailVerification);

        return redirect()->to(base_url('auth/login'))->with('success', 'Contraseña actualizada exitosamente. Por favor inicie sesión con su nueva contraseña.');
    }
}
