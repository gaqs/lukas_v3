<?php

namespace App\Controllers;

use Config\Services;
use App\Models\UserSurveyModel;

class Home extends BaseController
{
    protected $userSurveysModel;
    protected $validation;

    public function __construct()
    {
        $this->validation = Services::validation();
        $this->userSurveysModel  = new UserSurveyModel();
    }

    public function index(): string
    {
        return view('web/sections/home');
    }
    

    public function briefing()
    {
        //verificar si el usuario tiene un formulario asociado
        $user_survey = $this->userSurveysModel->where('user_id', session()->get('id'))
                                              ->where('results_id', 1)
                                              ->asObject()
                                              ->first();
        $data = [
            'id' => $this->request->getGet('survey_id'),
            'user_survey_id' => $user_survey ? $user_survey->id : '',
        ];

        return view('web/sections/briefing', $data);
    }


    public function contact()
    {
        return view('web/sections/contact');
    }

    public function helpme()
    {
        //limitador de mensajes para evitar spam
        $ip = $this->request->getIPAddress();
        $cache = cache();

        $key = 'contact_form_'.md5($ip);

        if( $cache->get($key) ){
            return redirect()->back()->with('ohfuck', 'Debe esperar unos minutos antes de volver a enviar un mensaje.');
        }

        $request = $this->request->getPost();

        if( !$this->validation->run($request, 'contact_rules') ){
            return redirect()->back()->withInput()->with('errors', $this->validation->getErrors());
        }
        $data = [
            'name'    => $request['name'],
            'phone'   => $request['phone'],
            'email'   => $request['email'],
            'subject' => $request['subject'],
            'message' => $request['message']
        ];

        $message = view('email/help_me', $data);
        $send = sendEmail( $request['email'], null, 'Contacto desde formulario soporte', $message, null);

        if( $send ){
            $cache->save($key,true,180);
            return redirect()->back()->with('yeah', 'Mensaje enviado correctamente');
        }else{
            return redirect()->back()->with('ohfuck', 'Hubo un error al enviar el mensaje. Pruebe nuevamente o desde su correo personal a lukasparaemprender@gmail.com');
        }

        
    }
}
