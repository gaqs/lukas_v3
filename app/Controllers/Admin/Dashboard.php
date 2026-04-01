<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\UserProfileModel;
use App\Models\UserSurveyModel;

class Dashboard extends BaseController
{
    protected $userProfileModel;
    protected $userSurveyModel;

    public function __construct()
    {
        $this->userProfileModel = new UserProfileModel();
        $this->userSurveyModel = new UserSurveyModel();
    }

    public function index()
    {

        $data['users'] = $this->userProfileModel->getAllUsers();

        $data['qty_users']  = $this->userProfileModel->countAllResults();
        $data['qty_post']   = $this->userSurveyModel->where('results_id', 2)->countAllResults();
        $data['qty_1']      = $this->userSurveyModel->where('surveys_id', 1)->countAllResults();
        $data['qty_2']      = $this->userSurveyModel->where('surveys_id', 2)->countAllResults();

        return view('admin/sections/dashboard', $data);
    }
}
