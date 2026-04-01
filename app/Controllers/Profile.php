<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

use Config\Services;

use App\Models\UserProfileModel;
use App\Models\UserEmailVerificationModel;
use App\Models\UserBankModel;
use App\Models\UserSurveyModel;

class Profile extends ResourceController
{
    protected $userProfileModel;
    protected $userBankModel;
    protected $userSurveyModel;
    protected $userEmailVerificationModel;

    protected $validation;

    public function __construct()
    {
        $this->userProfileModel = new UserProfileModel();
        $this->userBankModel = new UserBankModel();
        $this->userSurveyModel = new UserSurveyModel();
        $this->userEmailVerificationModel = new UserEmailVerificationModel();
        $this->validation = Services::validation();
    }
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        //verificar si el rut y correo estan asociados entre ambas tablas
        $data['user'] = $this->userProfileModel->select('user_profile.*, uev.email')
                                                ->join('user_email_verifications uev', 'uev.id = user_profile.user_email_id')
                                                ->where('user_profile.id', session()->get('id'))
                                                ->asObject()
                                                ->first();
        //banco del usuario logeado
        $data['bank'] = $this->userBankModel->where('user_id', session()->get('id'))->asObject()->first();
        //encuestas del usuario logeado
        $data['user_surveys'] = $this->userSurveyModel->getSurveysByUserId( session()->get('id') );
        
        return view('web/sections/profile/index', $data);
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
        //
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
        //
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

        if( !$this->validation->run($request, 'update_profile_rules') ){
            return redirect()->back()->withInput()->with('errors_user', $this->validation->getErrors());
        }

        $data = [
            'id' => session()->get('id'),
            'name' => $request['name'],
            'lastname' => $request['lastname'],
            'rut' => $request['rut'],
            'sex' => $request['sex'],
            'birthday' => $request['birthday'],
            'phone' => $request['phone'],
            'sector' => $request['sector'],
            'address' => $request['address'],
            'optional_email' => $request['optional_email'],
            'id_native' => $request['id_native'],
            'agrupation' => $request['agrupation']
        ];

        $update_db = $this->userProfileModel->save($data);

        if($update_db){
            return redirect()->back()->with('success_user', 'Perfil actualizado correctamente');
        }else{
            return redirect()->back()->withInput()->with('error_user', 'Error al actualizar el perfil');
        }
    }


    public function update_password()
    {
        $request = $this->request->getPost();

        if( !$this->validation->run($request, 'update_password_profile_rules') ){
            return redirect()->back()->withInput()->with('errors_password', $this->validation->getErrors());
        }

        $data = [
            'id' => session()->get('id'), 
            'password' => $request['password']
        ];

        $update_db = $this->userProfileModel->save($data);

        if($update_db){
            session()->regenerate(true);
            return redirect()->to('auth/login')->with('success_password', 'Contraseña actualizada exitosamente. Por favor inicie sesión con su nueva contraseña.');
        }else{
            return redirect()->back()->withInput()->with('error_password', 'Error al actualizar la contraseña');
        }
    }


    public function update_bank()
    {
        $request = $this->request->getPost();
        
        if( !$this->validation->run($request, 'update_bank_rules') ){
            return redirect()->back()->withInput()->with('errors_bank', $this->validation->getErrors());
        }

        //busco la id del banco asociada al usuario
        $bank = $this->userBankModel->getUserBankId(session()->get('id'));

        $data = [
            'id' => $bank ? $bank->id : null,
            'user_id' => session()->get('id'),
            'name' => $request['bank_name'],
            'type' => $request['bank_type'],
            'number' => $request['bank_number'],
        ];

        $update_db = $this->userBankModel->save($data);

        if($update_db){
            return redirect()->to('profile')->with('success_bank', 'Datos bancarios actualizados correctamente');
        }else{
            return redirect()->back()->withInput()->with('error_bank', 'Error al actualizar datos bancarios');
        }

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
        //
    }
}
