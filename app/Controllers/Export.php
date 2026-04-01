<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Database\Migrations\UserBank;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\UserProfileModel;
use App\Models\SurveyAnswerModel;
use App\Models\UserBankModel;

use Dompdf\Dompdf;
use Dompdf\Options;
use ZipArchive;

class Export extends BaseController
{

    protected $userProfileModel;
    protected $surveyAnswerModel;
    protected $userBankModel;
    
    public function __construct()
    {
        require_once(ROOTPATH. "public/dist/dompdf-3.1.5/autoload.inc.php");

        $this->userProfileModel = new UserProfileModel();
        $this->surveyAnswerModel = new SurveyAnswerModel();
        $this->userBankModel = new UserBankModel();
    }

    public function export_user_survey()
    {
        $data = [];
        $user_id = $this->request->getGet('user_id');
        $survey_id = $this->request->getGet('survey_id');

        if(session()->get('id') != $user_id && session()->get('role') != 'admin'){ 
            return redirect()->to("/")->with('ohfuck', 'No tiene permisos para exportar a este formulario.');
        }
        
        $data = $this->exportForm($user_id, $survey_id);

        $options = new Options();
        $options->set('defaultFont', 'sans-serif');
        $options->set('fontHeightRatio', '1');
        $options->set('defaultPaperSize', 'a4');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml( view('admin/pdfview', $data) );
        $dompdf->render();
        $dompdf->stream('export_user_'.$user_id.'.pdf', array("Attachment" => false));
        exit;
    }

    public function download_postulation()
    {
        helper('filesystem');

        $user_id = $this->request->getGet('user_id');
        $survey_id = $this->request->getGet('survey_id');

        $data = $this->exportForm($user_id, $survey_id);
        $options = new Options();
        $options->set('defaultFont', 'sans-serif');
        $options->set('fontHeightRatio', '1');
        $options->set('defaultPaperSize', 'a4');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml( view('admin/pdfview', $data) );
        $dompdf->render();

        $files = [];
        $tempFolder = WRITEPATH.'temp/';

        //formulario del usuario
        $user_form = $tempFolder.$data['user']->rut.'.pdf';
        write_file( $user_form, $dompdf->output()); 
        if(file_exists($user_form)){
            $files[] = $user_form;
        }
        //archivos adjuntos del usuario
        $directory = ROOTPATH .'public/uploads/usuarios/'.$data['user']->id.'/'.$survey_id.'/';
        if (is_dir($directory)) {
            $map = scandir($directory);
            foreach ($map as $file) {
                if ($file === '.' || $file === '..' || $file === 'index.html') continue;
                $full_path = $directory . $file;
                if (is_file($full_path)) $files[] = $full_path;
            }
        }
        
        //creacion del archivo zip con todos los archivos
        $zipname = $tempFolder.$data['user']->rut.'_'.time().'.zip';
        $zip = new \ZipArchive;

        if($zip->open($zipname, \ZipArchive::CREATE|\ZipArchive::OVERWRITE) !== true){
            throw new \Exception('No se pudo crear el archivo zip');
        }
        foreach ($files as $key => $value) {
            $zip->addFile($value, basename($value));
        }
        $zip->close();

        register_shutdown_function(function() use ($zipname, $user_form) {
            if (file_exists($zipname)) unlink($zipname);
            if (file_exists($user_form)) unlink($user_form);
        });

        return $this->response->download($zipname, null)->setFileName($data['user']->rut.'.zip');
         
    }

    public function exportForm($user_id, $survey_id)
    {
        //preguntas
        $form_directory = ROOTPATH . "public/files/concursos/";
        $data['questions'] = file_get_contents( $form_directory . $survey_id . '.json');

        //respuestas
        $query = $this->surveyAnswerModel->surveyAnswersByUserId($user_id, $survey_id);
        $data['answers'] = reorderAnswersPerQuestion($query);

        //datos del usuario
        $data['user'] = $this->userProfileModel->getUser($user_id);

        //datos bancarios del usuario
        $data['bank'] = $this->userBankModel->where('user_id', $user_id)
                                            ->asObject()
                                            ->first();
        return $data; 
    }

    

}
