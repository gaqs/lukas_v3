<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\UserEmailVerificationModel;
use App\Models\UserProfileModel;
use CodeIgniter\I18n\Time;

//use Codeigniter\Shield\Models\UserIdentityModel;
//use CodeIgniter\HTTP\ResponseInterface;

class EmailVerification extends BaseController
{
    protected $cooldown_email;
    protected $cooldown_code;

    public function __construct()
    {
        //variable global reenvio correos del .env
        $this->cooldown_email = (int) env('email.resend.cooldown', 180); //tiempo en segundos, por defecto 3 minutos
        $this->cooldown_code = (int) env('code.expiretime', 3600); //tiempo en segundos, por defecto 1 hora
    }

    public function index()
    {
        $data = [];
        $preverification_email = session()->get('preverification_email');
        if( $preverification_email != null){
            $model = new UserEmailVerificationModel();
            //comprovar si tiene codigo previo y tiempo
            $pv_user = $model->where('email', $preverification_email)
                             ->asObject()
                             ->first();
            //se agregan al updated_at 3 min (para reenvio correo)
            $data['resend_aviable_at'] = Time::parse($pv_user->updated_at)->addSeconds($this->cooldown_email);

            $data['pv_user'] = $pv_user;
        }

        return view('auth/email_validation', $data);
    }

    public function sendVerificationCode()
    {     
        $verified = 0; 
        $email = $this->request->getPost('email');

        //validar que el correo sea valido
        if( !filter_var($email, FILTER_VALIDATE_EMAIL) ){
            return redirect()->back()->with('error', 'Correo electrónico no válido');
        }
        $model = new UserEmailVerificationModel();
        $user = $model->where('email', $email)->asObject()->first();

        //verificar si desde el updated_at han pasado 3 minutos para permitir reenviar el correo
        if( $user ){
            $updatedTime = Time::parse($user->updated_at);
            if( $updatedTime->isAfter(Time::now()->subSeconds($this->cooldown_email)) ){
                $now = Time::now();
                $cooldown = $updatedTime->addSeconds( $this->cooldown_email );
                return redirect()->back()->with('error', "Debe esperar ".$now->difference($cooldown)->getSeconds()." segundos para revalidar el correo");
            }

            //verificar si el codigo esta vencido, o si el usuario ya tiene un profile creado, ambos casos,  verified = 0
            $profileModel = new UserProfileModel();
            $profile = $profileModel->where('user_email_id', $user->id)->asObject()->first();
            if( Time::now()->isAfter($user->expires_at) || $profile ){
                $verified = 0;
            }  
        }

        $code = random_int(100000, 999999); // Generar código de 6 dígitos
    
        $data = [
            'id' => $user ? $user->id : null,
            'email' => $email,
            'code' => $code,
            'expires_at' => Time::now()->addSeconds($this->cooldown_code)->toDateTimeString(), // El código expira en 1 hora, pero se puede reenviar el correo en 3 minutos
            'verified' => $verified
        ];

        $model->save($data);
        //guardar correo en variable sesion
        session()->set('preverification_email', $email);

        //enviar correo con el codigo de verificacion
        $message = view('email/verification_email', ['code' => $data['code']]);

        $send = sendEmail($email, null, 'Código de verificación para Lukas para Emprender 2026', $message, null);

        if($send){
             return redirect()->to(base_url('auth/email_validation'))->with('success', 'Código de verificación enviado a su correo electrónico');
        }else{
            return redirect()->back()->with('error', 'Error al enviar el correo, por favor intente nuevamente');
        }

       

    }

    public function emailValidation()
    {
        $code = $this->request->getPost('code');
        $email = $this->request->getPost('email');

        $model = new UserEmailVerificationModel();
        $user = $model->where('email', $email)
                      ->where('code', $code)
                      ->asObject()
                      ->first();
        //si correo y codigo no coinciden, o el codigo ha expirado (tiempo maximo: 1 hora), mostrar error
        if( empty($user) || Time::now()->isAfter($user->expires_at)){
            return redirect()->back()->with('error', 'Código de verificación inválido o expirado');
        }
        //actualizar tabla de verificacion de correo, seteando verified en 1
        $user->verified = 1;
        $model->save($user);
        
        //solo por orden, eliminamos el preverification y lo pasamos a verified
        session()->remove('preverification_email');
        session()->set([
            'verified_email_id' => $user->id,
            'verified_email'    => $email,
        ]);

        return redirect()
            ->to(base_url('auth/register'))
            ->with('success', 'Correo verificado exitosamente. Por favor complete el formulario.');

    }

    public function destroy()
    {
        session()->destroy();

        return redirect()->to(base_url('auth/email_validation'))->with('error', 'Por favor re ingrese el correo que desea validar.');
    }
}
