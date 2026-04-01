<?php

namespace App\Models;

use CodeIgniter\Model;

class UserSurveyModel extends Model
{
    protected $table            = 'users_surveys';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'surveys_id',
        'results_id',
        'result_information',
        'confirmation_email',
        'created_at',
        'updated_at',
        'deleted_at',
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

    //recupera formularios anteriores del usuario, sus nombres y status en el cual estan
    public function getSurveysByUserId($user_id)
    {   
        $builder = $this->db->table('users_surveys us');
        $surveys = $builder->select('us.id, 
                                    us.user_id, 
                                    us.surveys_id, 
                                    s.name, 
                                    us.results_id, 
                                    rc.status, 
                                    us.result_information, 
                                    us.created_at, 
                                    us.updated_at, 
                                    us.deleted_at')
                            ->join('surveys s',             's.id = us.surveys_id', 'left')
                            ->join('user_profile u',        'u.id = us.user_id', 'left')
                            ->join('results_category rc',   'us.results_id = rc.id', 'left')
                            ->where('us.user_id', $user_id ) // ->where('us.deleted_at', null)
                            ->get()
                            ->getResult();                  
        return $surveys;
    }

    //recupera todas las postulaciones con datos basicos del usuario (muestra todos los usuarios, incluso los softdeleted)
    public function getAllPostulation($category_id = null)
    {
        $builder = $this->db->table('users_surveys us');
        $builder->select("us.id,
                        u.id as user_id,
                        u.name,
                        u.lastname,
                        u.rut,
                        s.name as category_name,
                        us.surveys_id,
                        us.results_id,
                        CASE 
                            WHEN us.results_id = 1 THEN 'Guardado'
                            WHEN us.results_id = 2 THEN 'Enviado'
                            WHEN us.results_id = 3 THEN 'Eliminado'
                        END as result_status,
                        us.updated_at")
                    ->join('user_profile u',    'u.id = us.user_id', 'left')
                    ->join('surveys s',         's.id = us.surveys_id', 'left');

        if( !empty($category_id) ){
            $builder->where('us.surveys_id', $category_id);
        }

        $surveys = $builder->get()->getResultObject();
        
        return $surveys;
    }
}
