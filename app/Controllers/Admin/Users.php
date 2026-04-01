<?php

namespace App\Controllers\Admin;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

use Config\Services;

use App\Models\UserProfileModel;
use App\Models\UserBankModel;
use App\Models\UserSurveyModel;
use App\Models\SurveyAnswerModel;

class Users extends ResourceController
{
    protected $userProfileModel;
    protected $userBankModel;
    protected $userSurveyModel;
    protected $surveyAnswersModel;

    protected $validation;

    public function __construct()
    {
        $this->userProfileModel = new UserProfileModel();
        $this->userBankModel = new UserBankModel();
        $this->userSurveyModel = new UserSurveyModel();
        $this->surveyAnswersModel = new SurveyAnswerModel();

        $this->validation = Services::validation();
    }

    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['users'] = $this->userProfileModel->getAllUsers();
        return view('admin/sections/users/index', $data);
    }


    /**
     * Return a new resource object, with default properties.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        //
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        //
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
        $data['user'] = $this->userProfileModel->getUser($id);
        $data['bank'] = $this->userBankModel->where('user_id', $id)->asObject()->first();
        return view('admin/sections/users/edit', $data);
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
        $errors = [];
        $request = $this->request->getPost();

        $userData = [
            'id'            => $request['id'],
            'name'          => $request['name'],
            'lastname'      => $request['lastname'],
            'rut'           => $request['rut'],
            'sex'           => $request['sex'],
            'birthday'      => $request['birthday'],
            'phone'         => $request['phone'],
            'sector'        => $request['sector'],
            'address'       => $request['address'],
            'optional_email'=> $request['optional_email'],
            'id_native'     => $request['id_native'],
            'agrupation'    => $request['agrupation'],
        ];

        if( !$this->validation->run($userData, 'update_profile_rules') ){
            return redirect()->back()->withInput()->with('errors_user', $this->validation->getErrors());
        }

        $bankData = [
            'id'        => $request['bank_id'],
            'user_id'   => $request['id'],
            'name'      => $request['bank_name'],
            'type'      => $request['bank_type'],
            'number'    => $request['bank_number'],
        ];

        if( !$this->validation->run($userData, 'update_bank_rules') ){
            return redirect()->back()->withInput()->with('errors_bank', $this->validation->getErrors());
        }

        $this->userProfileModel->save($userData);
        $this->userBankModel->save($bankData);

        return redirect()->back()->withInput()->with('yeah', 'Usuario actualizado correctamente');

        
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
        $user = $this->userProfileModel->delete($id);
        //borrar todos los user_survey y survey_answer
        $this->userSurveyModel->where('user_id', $id)->delete();
        $user_surveys = $this->userSurveyModel->where('user_id', $id)->asObject()->findAll();   
        foreach ($user_surveys as $us){
            $this->surveyAnswersModel->where('user_survey_id', $us->id);
        }
        return redirect()->back()->with('yeah', 'Usuario eliminado correctamente');
    }
}
