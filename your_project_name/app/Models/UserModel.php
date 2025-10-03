<?php namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users6';     // Table name
    protected $primaryKey = 'id';         // Primary key

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';  // return as array (or 'object')
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'name',
        'email',
        'password',
        'role',
        'created_at',
        'updated_at',
    ];

    // Auto-manage created_at & updated_at
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation rules
    protected $validationRules    = [
        'name'     => 'required|min_length[3]|max_length[100]',
        'email'    => 'required|valid_email|is_unique[users6.email]',
        'password' => 'required|min_length[6]',
        'role'     => 'in_list[user,admin]'   
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    // 🔹 Model callbacks
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    /**
     * Hash password before saving
     */
    protected function hashPassword(array $data)
    {
        if (!empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
}
