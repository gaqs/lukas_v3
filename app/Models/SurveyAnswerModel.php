<?php

namespace App\Models;

use CodeIgniter\Model;

class SurveyAnswerModel extends Model
{
    protected $table            = 'survey_answers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'users_surveys_id',
        'section',
        'question_number', 
        'answer',
        'category_number',
        'score',
        'deleted_at'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    //recupera todas las respuestas por usuario y formulario especifico
    public function surveyAnswersByUserId($user_id, $survey_id)
    {
        $builder = $this->db->table('survey_answers as sa');

        $answers = $builder->select('sa.section, 
                                    sa.question_number, 
                                    sa.answer, 
                                    us.results_id, 
                                    us.surveys_id')
                            ->join('users_surveys us', 'us.id = sa.users_surveys_id')
                            ->where('us.surveys_id', $survey_id )
                            ->where('us.user_id', $user_id)
                            ->get()->getResultArray();
        return $answers;

    }
}
