<?php

namespace App\Controllers\Admin;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

use Config\Services;

use App\Models\userSurveyModel;
use App\Models\SurveyAnswerModel;
use App\Models\UserBankModel;
use App\Models\UserProfileModel;

class Surveys extends ResourceController
{
    protected $userSurveysModel;
    protected $surveyAnswersModel;
    protected $userProfileModel;
    protected $userBankModel;

    protected $validation;

    public function __construct()
    {
        $this->userProfileModel     = new UserProfileModel();
        $this->userSurveysModel     = new userSurveyModel();
        $this->surveyAnswersModel   = new SurveyAnswerModel();
        $this->userBankModel        = new UserBankModel();

        $this->validation = Services::validation();
    }
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['surveys'] = $this->userSurveysModel->getAllPostulation();
        return view('admin/sections/surveys/index', $data);
    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        $data['surveys'] = $this->userSurveysModel->getAllPostulation($id);
        $data['survey_id'] = $id;
        return view('admin/sections/surveys/index', $data);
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
        $user_survey = $this->userSurveysModel->where('id',$id)->asObject()->withDeleted()->first(); 

        $user_id = $user_survey->user_id;//solo para manejor de datos en esta funcion
        $survey_id = $user_survey->surveys_id;//solo para manejor de datos en esta funcion

        $data['answers'] = [];
        $data['files'] = [];

        $questions_dir = ROOTPATH.'public/files/concursos/'; //carpeta file para archivos internos
        $questions = file_get_contents( $questions_dir . $survey_id.'.json'); //preguntas dependiendo de la categoria

        $userfiles_dir = ROOTPATH.'public/uploads/usuarios/'.$user_id.'/'.$survey_id; //carpeta uploads, lo que suben los usuarios

        //datos basicos del usuario (siempre presentes)
        $user = $this->userProfileModel->getUser( $user_id );
        $bank = $this->userBankModel->where('user_id', $user_id)->asObject()->first();

        $data = [
            'user_survey' => $user_survey,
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

        return view('admin/sections/surveys/edit', $data);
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
        $user_survey = $this->userSurveysModel->where('id',$id)->asObject()->withDeleted()->first(); 

        $request = $this->request->getPost();
        $files = $this->request->getFiles();
        $user_id = $user_survey->user_id;

        return $this->saveFormAsAdmin($request, $files, $user_id, $user_survey->id);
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
        //El administrador no puede eliminar postulaciones de usuarios, por motivos de seguridad
    }




    public function saveFormAsAdmin($request, $files, $user_id, $user_survey_id)
    {
        $questions_dir = ROOTPATH.'public/files/concursos/';
        $questions_json = file_get_contents($questions_dir . $request['survey_id'] . '.json');
        $questions = json_decode($questions_json, true);

        //1.- guardar o actualizar respuestas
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

        //2.- manejo archivos 
        $files_directory  = ROOTPATH . 'public/uploads/usuarios/'.$user_id.'/'. $request['survey_id'] . '/'; //public/files/usuarios/[user_id (n)]/[survey_id (1 ó 2)]
        if( $files ){
            $aux = 1;
            foreach ($files as $type => $fileGroup) {
                $upload_files = manageFiles_v2($aux, $fileGroup, $type, $files_directory);
                $aux ++;

                if(!$upload_files){
                    return redirect()->back()->withInput()->with('error_files', 'No fue posible subir el archivo');
                }
            }
        }

        // 4.- Verificar si se guarda o se envía. De enviarse debe tener todos los archivos y respuestas.
        // 1 = Guardado
        // 2 = Enviado
        // 3 = Eliminado
        $data = [
            'id' => $user_survey_id,
            'results_id' => $request['results_id']
        ];
        
        if( $request['results_id'] == '1'){
            //verificar si tiene otros formularios activos
            $forms = $this->userSurveysModel->where('user_id', $user_id)
                                            ->whereIn('results_id', [1, 2])
                                            ->where('id !=', $user_survey_id)
                                            ->asObject()->find();        
            if( empty($forms) ){
                $data['deleted_at'] = null;
                $this->userSurveysModel->save($data);
            }else{
                return redirect()->to( base_url('admin/surveys/edit/'.$user_survey_id ) )->with('ohfuck', 'No se puede cambiar el estado de postulación, el usuario posee una postulacion activa.');
            } 
        }
        else if($request['results_id'] == '3'){
            $this->userSurveysModel->save($data);
            $this->userSurveysModel->delete($user_survey_id); //with softdelete
        }
        else if( $request['results_id'] == '2' ){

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
        
            $user_survey = $this->userSurveysModel->where('id', $user_survey_id)->asObject()->first();
            if( $user_survey->confirmation_email == 0 ){ //verifica si se envio correctamente el email de postulación
                //recupera informacion del usuario y envia correo de confirmacion
                $user = $this->userProfileModel->getUser($user_survey->user_id);
                $emailData = [
                    'nombre'      => $user->name,
                    'apellido'    => $user->lastname,
                    'update_date' => date('d-m-Y').' a las '.date('H:i'),
                    'link'        => base_url(),
                ];
                //correo envio postulacion
                $message = view('email/confirm_postulation', $emailData);
                $send = sendEmail($user->email, null, 'Postulación confirmada Lukas para Emprender 2026', $message, null);
                if( $send ){
                    $this->userSurveysModel->save(['id'=> $user_survey_id, 'confirmation_email' => '1']);
                }
            }

            return redirect()->to(  base_url('admin/surveys/edit/'.$user_survey_id ) )->with('yeah', '<b>POSTULACIÓN ENVIADA CORRECTAMENTE</b>.');
        }

        return redirect()->to( base_url('admin/surveys/edit/'.$user_survey_id ) )->with('yeah', 'FORMULARIO GUARDADO CORRECTAMENTE.');

    }

}
