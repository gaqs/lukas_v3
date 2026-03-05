<?php

namespace App\Controllers\Auth;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;
use App\Models\UserProfileModel;

class Register extends ResourceController
{
    protected $userProfileRules;
    protected $userProfileModel;

    public function __construct()
    {
        $this->userProfileRules = Services::validation();
        $this->userProfileModel = new UserProfileModel();
    }
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        //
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
        $data = [
            'user_email_id' => session()->get('verified_email_id'),
            'email' => session()->get('verified_email'),
        ];
        return view('auth/register', $data);
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        $request = $this->request->getPost();

        if( !$this->userProfileRules->run($request, 'register_rules') ){
            return redirect()->back()->withInput()->with('errors', $this->userProfileRules->getErrors());
        }

        $userData = [
            'user_email_id' => $request['user_email_id'],
            'name'          => $request['name'],
            'lastname'      => $request['lastname'],
            'rut'           => $request['rut'],
            'password'      => $request['password'],
        ];

        $this->userProfileModel->save($userData);

        //limpiar session 
        session()->remove(['verified_email_id', 'verified_email']);

        return redirect()->to('auth/login')->with('success', 'Cuenta creada exitosamente. Por favor inicie sesión.');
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
        //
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
