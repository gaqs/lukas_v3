<?php

namespace App\Models;

use CodeIgniter\Model;

class UserProfileModel extends Model
{
    protected $table            = 'user_profile';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_email_id',
        'rut',
        'name',
        'lastname',
        'sex',
        'birthday',
        'sector',
        'address',
        'phone',
        'optional_email',
        'password',
        'agrupation',
        'id_native',
        'role',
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
    protected $beforeInsert   = ['passwordHash'];
    protected $afterInsert    = [];
    protected $beforeUpdate   = ['passwordHash'];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    //hash de password
    protected function passwordHash(array $data): array
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    public function getUser($id)
    {
        $user = $this->select('user_profile.*, uev.email')
                    ->join('user_email_verifications uev', 'uev.id = user_profile.user_email_id')
                    ->where('user_profile.id', $id)
                    ->asObject()
                    ->first();
        return $user;
        
    }

    public function getAllUsers()
    {
        $user = $this->select('user_profile.*, uev.email')
                    ->join('user_email_verifications uev', 'uev.id = user_profile.user_email_id')
                    ->asObject()
                    ->findAll();
        return $user;
        
    }
}
