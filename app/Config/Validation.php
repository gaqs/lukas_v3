<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Validation\StrictRules\CreditCardRules;
use CodeIgniter\Validation\StrictRules\FileRules;
use CodeIgniter\Validation\StrictRules\FormatRules;
use CodeIgniter\Validation\StrictRules\Rules;
use App\Validation\RutValidation;

class Validation extends BaseConfig
{
    // --------------------------------------------------------------------
    // Setup
    // --------------------------------------------------------------------

    /**
     * Stores the classes that contain the
     * rules that are available.
     *
     * @var list<string>
     */
    public array $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
        RutValidation::class,
    ];

    /**
     * Specifies the views that are used to display the
     * errors.
     *
     * @var array<string, string>
     */
    public array $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];
    
    // --------------------------------------------------------------------
    // Rules  of Registration
    // --------------------------------------------------------------------
    public $register_rules = [
        'user_email_id' => [
            'label' => 'ID de verificación de correo',
            'rules' => [
                'required',
                'integer'
            ],
        ],
        'name' => [
            'label' => 'nombre',
            'rules' => [
                'required',
                'min_length[3]',
                'max_length[254]',
            ],
        ],
        'lastname' => [
            'label' => 'apellido',
            'rules' => [
                'required',
                'min_length[3]',
                'max_length[254]',
            ],
        ],
        'rut' => [
            'label' => 'RUT',
            'rules' => [
                'required',
                'max_length[11]',
                'min_length[3]',
                'regex_match[^0*(\d{1,3}(\.?\d{3})*)\-?([\dkK])$]',
                'is_unique[user_profile.rut]',
                'validate_rut[user_profile.rut]',
            ],
            'errors' => [
                'validate_rut' => 'RUT ingresado contiene errores.'
            ],
        ],
        'password' => [
            'label' => 'contraseña',
            'rules' => 'required|min_length[6]',
        ],
        'repeat_password' => [
            'label' => 'confirmar contraseña',
            'rules' => 'required|matches[password]',
        ],
    ];
    // --------------------------------------------------------------------
    // Rules  of Login
    // --------------------------------------------------------------------
    public $login_rules = [
        'rut' => [
            'label' => 'RUT',
            'rules' => [
                'required',
                'max_length[11]',
                'min_length[3]',
                'regex_match[^0*(\d{1,3}(\.?\d{3})*)\-?([\dkK])$]',
                'validate_rut[user_profile.rut]',
            ],
            'errors' => [
                'validate_rut' => 'RUT ingresado contiene errores.'
            ],
        ],
        'password' => [
            'label' => 'contraseña',
            'rules' => 'required|min_length[6]',
        ],
    ];
    // --------------------------------------------------------------------
    // Rules of Password reset send email
    // --------------------------------------------------------------------
    public $password_reset_rules = [
        'rut' => [
            'label' => 'RUT',
            'rules' => [
                'required',
                'max_length[11]',
                'min_length[3]',
                'regex_match[^0*(\d{1,3}(\.?\d{3})*)\-?([\dkK])$]',
                'validate_rut[user_profile.rut]',
            ],
            'errors' => [
                'validate_rut' => 'RUT ingresado contiene errores.'
            ],
        ],
        'email' => [
            'label' => 'correo electrónico',
            'rules' => [
                'required',
                'valid_email',
            ],
        ],
    ];
    // --------------------------------------------------------------------
    // Rules of update password via reset
    // --------------------------------------------------------------------
    public $update_password_rules = [
        'password' => [
            'label' => 'contraseña',
            'rules' => 'required|min_length[6]',
        ],
        'repeat_password' => [
            'label' => 'confirmar contraseña',
            'rules' => 'required|matches[password]',
        ],
    ];
    // --------------------------------------------------------------------
    // Rules of update user profile
    // --------------------------------------------------------------------
    public $update_profile_rules = [
        'name' => [
            'label' => 'nombre',
            'rules' => [
                'required',
                'min_length[3]',
                'max_length[254]',
            ],
        ],
        'lastname' => [
            'label' => 'apellido',
            'rules' => [
                'required',
                'min_length[3]',
                'max_length[254]',
            ],
        ],
        'rut' => [
            'label' => 'RUT',
            'rules' => [
                'required',
                'max_length[11]',
                'min_length[3]',
                'regex_match[^0*(\d{1,3}(\.?\d{3})*)\-?([\dkK])$]',
                'validate_rut[user_profile.rut]',
            ],
            'errors' => [
                'validate_rut' => 'RUT ingresado contiene errores.'
            ],
        ],
        'phone' => [
            'label' => 'teléfono',
            'rules' => [
                'max_length[8]',
                'permit_empty'
            ],
        ],
        'address' => [
            'label' => 'dirección',
            'rules' => [
                'permit_empty',
                'max_length[255]',
                'permit_empty'
            ],
        ],
        /* email ya validado y bloqueado en perfil
        'email' => [
           'label' => 'correo electrónico',
            'rules' => [
                'required',
                'valid_email',
            ],
        ],*/
        'optional_email' => [
            'label' => 'correo electrónico opcional',
            'rules' => [
                'permit_empty',
                'valid_email',
            ],
        ],
        'agrupation' => [
            'label' => 'agrupación',
            'rules' => [
                'permit_empty',
                'max_length[255]',
            ],
        ],
    ];
    // --------------------------------------------------------------------
    // Rules of update password
    // --------------------------------------------------------------------
    public $update_password_profile_rules = [
        'old_password' => [
            'label' => 'contraseña actual',
            'rules' => 'required|min_length[6]|verify_old_pass',
            'errors' => [
                'verify_old_pass' => 'La contraseña actual es incorrecta.'
            ]
        ],
        'password' => [
            'label' => 'contraseña',
            'rules' => 'required|min_length[6]',
        ],
        'repeat_password' => [
            'label' => 'confirmar contraseña',
            'rules' => 'required|matches[password]',
        ],
    ];
    // --------------------------------------------------------------------
    // Rules of update bank
    // --------------------------------------------------------------------
    public $update_bank_rules = [
        'name' => [
            'label' => 'nombre del banco',
            'rules' => 'permit_empty'
        ],
        'type' => [
            'label' => 'tipo de cuenta',
            'rules' => 'permit_empty'
        ],
        'number' => [
            'label' => 'numero de cuenta',
            'rules' => 'permit_empty'
        ]
    ];
    // --------------------------------------------------------------------
    // Rules of update bank
    // --------------------------------------------------------------------
    public $contact_rules = [
        'name'    => [
            'label' => 'nombre',
            'rules' => 'required|min_length[6]',
        ], 
        'phone'   => [
            'label' => 'teléfono',
            'rules' => 'permit_empty',
        ], 
        'email'   => [
            'label' => 'correo electrónico',
            'rules' => 'required|min_length[6]|valid_email',
        ],   
        'subject' => [
            'label' => 'asunto',
            'rules' => 'required|min_length[6]|max_length[100]',
        ],
        'message' => [
            'label' => 'mensaje',
            'rules' => 'required|min_length[10]|max_length[500]',
        ],
    ];
    



}
