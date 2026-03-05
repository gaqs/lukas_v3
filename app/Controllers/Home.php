<?php

namespace App\Controllers;

use App\Models\UserSurveyModel;

class Home extends BaseController
{
    protected $userSurveysModel;

    public function __construct()
    {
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
}
