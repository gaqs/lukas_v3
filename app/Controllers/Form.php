<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

use Config\Services;

use App\Models\UserProfileModel;
use App\Models\UserBankModel;
use App\Models\UserSurveyModel;
use App\Models\SurveyAnswerModel;

class Form extends ResourceController
{
    protected $surveyAnswersModel;
    protected $userSurveysModel;
    protected $userProfileModel;
    protected $userBankModel;

    protected $validation;

    public function __construct()
    {
        $this->surveyAnswersModel = new SurveyAnswerModel();
        $this->userSurveysModel  = new UserSurveyModel();
        $this->userProfileModel   = new UserProfileModel();
        $this->userBankModel     = new UserBankModel();

         $this->validation = Services::validation();
    }

    /**
     * Return a new resource object, with default properties.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        $user_id = session()->get('id');
        $survey_id = $this->request->getGet('survey_id');

        if( empty($survey_id) ){
            return redirect()->back()->with('ohfuck', 'No es posible ingresar a este formulario sin el identificador');
        }

        $questions_dir = ROOTPATH.'public/files/concursos/'; //carpeta file para archivos internos
        $questions = file_get_contents( $questions_dir . $survey_id.'.json'); //preguntas dependiendo de la categoria

        //Verificar si ya respondio esta categoria (solo se puede una categoria por RUT, o user_survey_id)
        $exiting = $this->userSurveysModel->where('user_id', $user_id)
                                          ->withDeleted()
                                          ->asObject()
                                          ->findAll();
        foreach ($exiting as $survey) {
            if( $survey->results_id == 2 ){
                return redirect()->to('/')->with('yeah', 'Ya tienes una postulación activa y enviada.');
            }

            if( $survey->results_id == 1 ){
                return redirect()->to( base_url('form/edit/'.$survey->id.'?survey_id='.$survey_id) );
            }

            if( $survey->results_id == 3 && $survey->surveys_id == $survey_id ){
                return redirect()->to('/')->with('ohfuck', 'No puedes volver a crear este formulario.');
            }
        }

        //datos basicos del usuario (siempre presentes)
        $user = $this->userProfileModel->getUser( $user_id );
        $bank = $this->userBankModel->where('user_id', $user_id)->asObject()->first();

        $data = [
            'user_id' => $user_id,
            'survey_id' =>  $survey_id,
            'questions' => $questions,
            'user' => $user,
            'bank' => $bank
        ];
        //primera vez llenando el formulario, no hay respuestas ni archivos subidos
        $data['answers'] = [];
        $data['files'] = [];

        return view('web/sections/form/index', $data);
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        $request = $this->request->getPost();
        $files = $this->request->getFiles();
        $user_id = session()->get('id');
        $user_survey_id = '';
        
        //primera vez guardado, no hay id de relacion entre usuario y formulario
        return $this->saveForm($request, $files, $user_id, $user_survey_id);
    }

    /**
     * Return the editable properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function edit($id = null)
    {
        $user_id = session()->get('id');
        $survey_id = $this->request->getGet('survey_id');
        $user_survey_id = $id;

        if( empty($survey_id) ){
            return redirect()->back()->with('ohfuck', 'No es posible ingresar a este formulario sin el identificador');
        }

        $data['answers'] = [];
        $data['files'] = [];

        //verificar si formulario es del usuario, de ser asi, verificar si es que lo envio o aun esta editable
        $user_survey = $this->userSurveysModel->where('id', $user_survey_id)
                                              ->where('user_id', $user_id)
                                              ->asObject()
                                              ->first();
        if( $user_survey->surveys_id != $survey_id || $user_survey->id != $id){
            return redirect()->back()->with('ohfuck', 'No es posible ingresar a este formulario.');
        }
        else if( $user_survey->results_id == 2 ){
            return redirect()->to( base_url() )->with('ohfuck', 'No es posible editar el formulario. Postulacion enviada el dia '.$user_survey->updated_at);
        }

        $questions_dir = ROOTPATH.'public/files/concursos/'; //carpeta file para archivos internos
        $questions = file_get_contents( $questions_dir . $survey_id.'.json'); //preguntas dependiendo de la categoria

        $userfiles_dir = ROOTPATH.'public/uploads/usuarios/'.$user_id.'/'.$survey_id; //carpeta uploads, lo que suben los usuarios

        //datos basicos del usuario (siempre presentes)
        $user = $this->userProfileModel->getUser( $user_id );
        $bank = $this->userBankModel->where('user_id', $user_id)->asObject()->first();

        $data = [
            'user_id' => $user_id,
            'survey_id' =>  $survey_id,
            'questions' => $questions,
            'user' => $user,
            'bank' => $bank
        ];

        //respuestas previas y archivos previamente guardados
        $answers = $this->surveyAnswersModel->surveyAnswersByUserId($user_id, $survey_id);
        if( !empty($answers) ){
            $data['answers'] = reorderAnswersPerQuestion($answers);
        }

        //archivos de la encueta, solo si existen
        $list = directory_map($userfiles_dir);
        //solo ingresa si es que hay archivos
        if( !empty($list) ){
            $file_list = [];
            foreach( $list as $key => $val){
                $section = substr($val, 0, 1);
                $question_number = substr($val, 2, 1);

                $file_list[$section][$question_number] = $val;
            }
            $data['files'] = $file_list;
        }

        $data['user_survey_id'] = $id;

        return view('web/sections/form/index', $data);
    }

    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        $request = $this->request->getPost();
        $files = $this->request->getFiles();
        $user_id = session()->get('id');

        $user_survey = $this->userSurveysModel->where('user_id', $user_id)
                                              ->where('surveys_id', $request['survey_id'])
                                              ->asObject()
                                              ->first();
        //primera vez guardado, no hay id de relacion entre usuario y formulario
        return $this->saveForm($request, $files, $user_id, $user_survey->id);
    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        $user_survey_id = $id;
        //eliminar archivos asociados al formulario
        $query = $this->userSurveysModel->select('surveys_id')
                                        ->where('id', $id)
                                        ->asObject()
                                        ->first();
        $files_path = ROOTPATH . "public/uploads/usuarios/".session()->get('id')."/".$query->surveys_id."/";
        //si directorio existe, elimina recursivamente los archivos y al final la carpeta
        if( is_dir($files_path) ){
            $files = array_diff( scandir($files_path), array('.', '..') );
            foreach ($files as $file) {
                unlink($files_path . $file);
            }
            rmdir($files_path);
        }
        //softdelete en user_surveys y survey_answers
        $data = [
            'id' => $user_survey_id,
            'results_id' => 3
        ];
        $this->userSurveysModel->save($data);
        $this->userSurveysModel->delete($user_survey_id); //with softdelete

        //$this->surveyAnswersModel->where('users_surveys_id', $user_survey_id)
        //                         ->delete(); //es necesario softdelete las respuestas? siendo que user_survey se encuentra eliminado?

        return redirect()->to( base_url('profile') )->with('yeah', 'Postulación <b>eliminada</b> correctamente.');
    }

    //delete the file of the user if belong to him
    public function delete_file()
    {
        $survey_id = $this->request->getGet('survey_id');
        $file_name = $this->request->getGet('file_name');
        $user_id = $this->request->getGet('user_id');

        $files_directory  = ROOTPATH . 'public/uploads/usuarios/'.$user_id.'/'.$survey_id .'/';

        if( !$user_id || empty($files_directory) ){
            return redirect()->back()->with('ohfuck', 'No es posible eliminar este archivo.');
        }

        array_map('unlink', glob( $files_directory . $file_name )); 

        return redirect()->back()->with('yeah', 'Archivo eliminado correctamente');
    }



    public function saveForm($request, $files, $user_id, $user_survey_id)
    {
        $questions_dir = ROOTPATH.'public/files/concursos/';
        $questions_json = file_get_contents($questions_dir . $request['survey_id'] . '.json');
        $questions = json_decode($questions_json, true);

        //1.- verificar datos basicos usuario y actualizar
        $userData = [
            'id'                => $user_id,
            'name'              => $request['name'],
            'lastname'          => $request['lastname'],
            'rut'               => $request['rut'],
            'sex'               => $request['sex'],
            'birthday'          => $request['birthday'],
            'phone'             => $request['phone'],
            'sector'            => $request['sector'],
            'address'           => $request['address'],
            'optional_email'    => $request['optional_email'],
            'id_native'         => $request['id_native'],
            'agrupation'        => $request['agrupation'],
        ];
        if( !$this->validation->run($userData, 'update_profile_rules') ){
            return redirect()->back()->withInput()->with('errors_user', $this->validation->getErrors());
        }
        $this->userProfileModel->save($userData);

        //2.- verificar banco del usuario y actualizar, si no, lo crea nuevo
        $bank = $this->userBankModel->getUserBankId($user_id);

        $bankData = [
            'id'        => $bank ? $bank->id : null,
            'user_id'   => $user_id,
            'name'      => $request['bank_name'],
            'type'      => $request['bank_type'],
            'number'    => $request['bank_number'],
        ];
        if( !$this->validation->run($bankData, 'update_bank_rules') ){
            return redirect()->back()->withInput()->with('errors_user', $this->validation->getErrors());
        }
        $this->userBankModel->save($bankData);

        //3.- guardar asociacion de usuario a formulario o verificar si ya existe
        if( empty($user_survey_id) ){
            $this->userSurveysModel->insert([
                'user_id' => $user_id,
                'surveys_id' => $request['survey_id'],
                'results_id' => 1,
            ]);
            $user_survey_id = $this->userSurveysModel->getInsertID(); //se recupera la id del insert
        }else{
            //actualizar fecha del ultimo cambio
            $this->userSurveysModel->set('updated_at', date('Y-m-d H:i:s'))
                                    ->where('id', $user_survey_id)
                                    ->update();
        }

        //4.- guardar o actualizar respuestas
        $answers = $request['data'] ?? [];

        for ($i=0; $i < count($answers); $i++) {
          for ($j=0; $j < count($answers[$i]); $j++) {

            $saved_answers = $this->surveyAnswersModel->select('id')
                                                    ->where('users_surveys_id', $user_survey_id)
                                                    ->where('section', $i)
                                                    ->where('question_number', $j)
                                                    ->asObject()
                                                    ->first();
            $this->surveyAnswersModel->save([
              'id'               => $saved_answers ? $saved_answers->id : null,
              'users_surveys_id' => $user_survey_id,
              'section'          => $i,
              'question_number'  => $j,
              'answer'           => $answers[$i][$j],
              'deleted_at'       => NULL
            ]);

          }
        }

        //5.- manejo archivos 
        $sections = [ 'comp' => 1, 'file' => 2]; //archivos complementarios y archivos obligatorios
        $files_directory  = ROOTPATH . 'public/uploads/usuarios/'.$user_id.'/'. $request['survey_id'] . '/'; //public/files/usuarios/[user_id (n)]/[survey_id (1 ó 2)]
        if( $files ){
            foreach ($files as $type => $fileGroup) {
                if( !isset($sections[$type]) ){
                    continue;
                }
                $upload_files = manageFiles_v2($sections[$type], $fileGroup, $type, $files_directory);

                if(!$upload_files){
                    return redirect()->back()->withInput()->with('error_files', 'No fue posible subir el archivo');
                }
            }
        }

        //6.- Verificar si se guarda o se envía. De enviarse debe tener todos los archivos y respuestas.
        $button = $request['form_button']; 

        if( $button == 'send' ){

            $answers_filled = allAnswersFilled($answers);

            if( !$answers_filled ){
                return redirect()->back()->withInput()->with('ohfuck', "No ha respondido todas las preguntas del formulario.");
            }

            $required_files = $questions['total_archivos'] ?? 0;
            $uploaded_files = uploadedFiles($request['survey_id'], $user_id);

            if( count($uploaded_files) < $required_files ){
                $faltantes = $required_files - count($uploaded_files);
                return redirect()->back()->withInput()->with('ohfuck', "Faltan {$faltantes} archivo(s) por subir.");
            }
        
            $data = [
                'id' => $user_survey_id,
                'results_id' => '2'
            ];
            $this->userSurveysModel->save($data);

            //enviar correo de confirmacion
             $emailData = [
              'nombre'      => session()->get('name'),
              'apellido'    => session()->get('lastname'),
              'update_date' => date('d-m-Y').' a las '.date('H:i'),
              'link'        => base_url(),
            ];
            //correo envio postulacion
            $message = view('email/confirm_postulation', $emailData);
            $send = sendEmail(session()->get('email'), null, 'Postulación confirmada Lukas para Emprender 2026', $message, null);

            if( $send ){
                return redirect()->to( base_url() )->with('yeah', 'POSTULACIÓN ENVIADA CORRECTAMENTE.<br>Se ha enviado un correo con la confirmación de su postulación.');
            }else{
                return redirect()->to( base_url() )->with('yeah', 'POSTULACIÓN ENVIADA CORRECTAMENTE.<br>No se logró enviar el correo de confirmación de su postulación.');
            }
        }

        return redirect()->to( base_url('form/edit/'.$user_survey_id.'?survey_id='.$request['survey_id'] ) )->with('yeah', 'FORMULARIO GUARDADO CORRECTAMENTE.<br>Postulación aún no enviada');

    }
}
