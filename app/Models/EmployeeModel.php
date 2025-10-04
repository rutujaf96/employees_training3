<?php namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table      = 'employees';
    protected $primaryKey = 'id';

    protected $useTimestamps = false;

    protected $allowedFields = ['name', 'email', 'department', 'date_of_joining'];

   
    public $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
        'email' => 'required|valid_email|max_length[150]|is_unique[employees.email,id,{id}]',
        'department' => 'required|max_length[100]',
        'date_of_joining' => 'required|valid_date[Y-m-d]'
    ];

    

}
